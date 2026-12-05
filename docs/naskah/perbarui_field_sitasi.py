#!/usr/bin/env python3
"""Betulkan itemData di field sitasi Mendeley (ADDIN CSL_CITATION) tanpa menghapus field-nya.

patch_naskah.py membaca pustaka dari field yang ada di naskah. Bila sebuah sitasi diganti lewat
"cari"/"ganti", field-nya dihapus dan karyanya ikut hilang dari pustaka, sehingga teks pengganti
tidak bisa dijadikan field lagi. Skrip ini menerapkan "perbaikan" pustaka.json langsung ke field
(itemData, uris tetap) dan, bila diminta, mengganti teks tampil sitasinya.

Pakai:
  perbarui_field_sitasi.py masuk.docx keluar.docx --pustaka pustaka.json --kunci kamran2024,shinde2017 \
      [--teks "Shinde dan Karode (2017)=Shinde et al. (2017)"] [--tegakkan "Judul artikel"]

--tegakkan menghilangkan huruf miring pada paragraf daftar pustaka yang memuat teks itu (judul
artikel jurnal tidak miring menurut APA 7). patch_naskah.py hanya mengganti bagian teks yang
berubah, sehingga judul yang tidak berubah tetap memakai format lamanya.
"""
import argparse
import json
import zipfile
from copy import deepcopy

from lxml import etree

W = "http://schemas.openxmlformats.org/wordprocessingml/2006/main"
PREFIX = "ADDIN CSL_CITATION "


def w(tag: str) -> str:
    return f"{{{W}}}{tag}"


def year(item: dict) -> str:
    parts = ((item.get("issued") or {}).get("date-parts") or [[""]])[0]
    return str(parts[0]) if parts else ""


def matches(item: dict, cocok: dict) -> bool:
    authors = item.get("author") or []
    family = authors[0].get("family", "") if authors else ""
    return family == cocok.get("family") and year(item) == str(cocok.get("tahun"))


def fields(body: etree._Element):
    """Setiap field: (daftar instrText, daftar w:t hasil) dalam urutan dokumen."""
    stack = []
    for element in body.iter(w("fldChar"), w("instrText"), w("t")):
        if element.tag == w("fldChar"):
            kind = element.get(w("fldCharType"))
            if kind == "begin":
                stack.append({"instr": [], "result": [], "separated": False})
            elif kind == "separate" and stack:
                stack[-1]["separated"] = True
            elif kind == "end" and stack:
                yield stack.pop()
        elif stack:
            current = stack[-1]
            if element.tag == w("instrText") and not current["separated"]:
                current["instr"].append(element)
            elif element.tag == w("t") and current["separated"]:
                current["result"].append(element)


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("masuk")
    parser.add_argument("keluar")
    parser.add_argument("--pustaka", required=True)
    parser.add_argument("--kunci", required=True, help="kunci perbaikan pustaka.json, dipisah koma")
    parser.add_argument("--teks", action="append", default=[], help='"teks lama=teks baru" untuk hasil field sitasi')
    parser.add_argument("--tegakkan", action="append", default=[], help="teks (judul) yang huruf miringnya dihilangkan")
    arguments = parser.parse_args()

    wanted = set(arguments.kunci.split(","))
    fixes = [fix for fix in json.load(open(arguments.pustaka, encoding="utf-8"))["perbaikan"] if fix["kunci"] in wanted]
    missing = wanted - {fix["kunci"] for fix in fixes}
    if missing:
        raise SystemExit(f"kunci tidak ada di perbaikan: {', '.join(sorted(missing))}")
    replacements = dict(pair.split("=", 1) for pair in arguments.teks)

    with zipfile.ZipFile(arguments.masuk) as archive:
        infos = archive.infolist()
        files = {info.filename: archive.read(info.filename) for info in infos}
    root = etree.fromstring(files["word/document.xml"])
    counts = {fix["kunci"]: 0 for fix in fixes}
    texts = {old: 0 for old in replacements}
    for field in fields(root.find(w("body"))):
        instruction = "".join(element.text or "" for element in field["instr"]).strip()
        if not instruction.startswith(PREFIX):
            continue
        data = json.loads(instruction[len(PREFIX):])
        changed = False
        for citation in data.get("citationItems", []):
            item = citation.get("itemData") or {}
            for fix in fixes:
                if matches(item, fix["cocok"]):
                    for name, value in deepcopy(fix["itemData"]).items():
                        if value is None:
                            item.pop(name, None)
                        else:
                            item[name] = value
                    counts[fix["kunci"]] += 1
                    changed = True
        result = "".join(element.text or "" for element in field["result"])
        if result in replacements:
            new = replacements[result]
            field["result"][0].text = new
            for element in field["result"][1:]:
                element.text = ""
            mendeley = data.setdefault("mendeley", {})
            mendeley["manualFormatting"] = new
            texts[result] += 1
            changed = True
        if changed:
            for fix in fixes:
                if any(matches(c.get("itemData") or {}, fix["cocok"]) for c in data.get("citationItems", [])):
                    label = new_label(data)
                    if label:
                        for key in ("formattedCitation", "plainTextFormattedCitation", "previouslyFormattedCitation"):
                            if key in data.get("mendeley", {}):
                                data["mendeley"][key] = label
            field["instr"][0].text = " " + PREFIX + json.dumps(data, ensure_ascii=False, separators=(",", ":")) + " "
            for element in field["instr"][1:]:
                element.text = ""
    for title in arguments.tegakkan:
        print(f"tegak \"{title}\": {upright(root, title)} run")
    files["word/document.xml"] = etree.tostring(root, xml_declaration=True, encoding="UTF-8", standalone=True)
    with zipfile.ZipFile(arguments.keluar, "w", zipfile.ZIP_DEFLATED) as archive:
        for info in infos:
            archive.writestr(info, files[info.filename])
    for key, count in counts.items():
        print(f"{key}: {count} field diperbarui")
    for old, count in texts.items():
        print(f"teks \"{old}\" → \"{replacements[old]}\": {count} field")
    return 0


def upright(root: etree._Element, title: str) -> int:
    """Hapus w:i/w:iCs pada run yang membentuk teks title di paragraf yang memuatnya."""
    changed = 0
    for paragraph in root.iter(w("p")):
        runs = [run for run in paragraph.iter(w("r")) if run.find(w("t")) is not None]
        text = "".join(run.find(w("t")).text or "" for run in runs)
        start = text.find(title)
        if start < 0:
            continue
        position = 0
        for run in runs:
            length = len(run.find(w("t")).text or "")
            if position < start + len(title) and position + length > start:
                properties = run.find(w("rPr"))
                for tag in ("i", "iCs"):
                    element = properties.find(w(tag)) if properties is not None else None
                    if element is not None:
                        properties.remove(element)
                        changed += 1
            position += length
    return changed


def new_label(data: dict) -> str:
    """Sitasi APA dalam kurung, mis. "(Shinde et al., 2017; Wibowo et al., 2024)"."""
    parts = []
    for citation in data.get("citationItems", []):
        item = citation.get("itemData") or {}
        authors = item.get("author") or []
        if not authors:
            return ""
        families = [author.get("family", "") for author in authors]
        names = families[0] if len(families) == 1 else f"{families[0]} & {families[1]}" if len(families) == 2 else f"{families[0]} et al."
        parts.append(f"{names}, {year(item)}")
    return "(" + "; ".join(parts) + ")"


if __name__ == "__main__":
    raise SystemExit(main())
