#!/usr/bin/env python3
"""Lengkapi field sitasi Mendeley (ADDIN CSL_CITATION) tanpa menghapus field-nya.

1. --ris: itemData yang belum punya URL/DOI diisi dari berkas RIS (UR, DO), dicocokkan dengan
   judul (huruf dan angka saja, 40 karakter pertama) atau, bila judul tidak cocok, penulis
   pertama dan tahun yang hanya dimiliki satu karya. Karya yang memakai Mendeley di Word
   kemudian membawa tautannya sendiri.
2. --label "awal judul=2026a": teks tampil tahun berhuruf (2026a/b/c) pada field yang memuat
   karya itu disamakan dengan daftar pustaka, untuk penulis yang punya beberapa karya setahun.

Pakai:
  lengkapi_sitasi.py masuk.docx keluar.docx --ris daftar-pustaka-lengkap.ris \
      --label "Technical assistance document=2026a" --label "Carbon monoxide=2026b"
"""
import argparse
import json
import re
import shutil
import zipfile

from lxml import etree

W = "{http://schemas.openxmlformats.org/wordprocessingml/2006/main}"
PREFIX = "ADDIN CSL_CITATION "


def key(title: str) -> str:
    return re.sub(r"[^a-z0-9]", "", title.lower())[:40]


def read_ris(path: str) -> list[dict]:
    records, current = [], {}
    for line in open(path, encoding="utf-8"):
        tag, _, value = line.rstrip("\n").partition("  - ")
        if tag == "TY":
            current = {"AU": []}
        elif tag == "ER":
            records.append(current)
        elif tag == "AU":
            current["AU"].append(value)
        elif tag in ("TI", "UR", "DO", "PY"):
            current.setdefault(tag, value)
    return records


def find(item: dict, records: list[dict]) -> dict | None:
    by_title = [r for r in records if key(r.get("TI", "")) == key(item.get("title", ""))]
    if len(by_title) == 1:
        return by_title[0]
    authors = item.get("author") or []
    family = (authors[0].get("family") or authors[0].get("literal") or "") if authors else ""
    parts = ((item.get("issued") or {}).get("date-parts") or [[""]])[0]
    year = str(parts[0]) if parts else ""
    by_author = [r for r in records if r["AU"] and r["AU"][0].split(",")[0] == family and r.get("PY", "")[:4] == year]
    return by_author[0] if len(by_author) == 1 else None


def fields(root):
    """(instrText elements, result runs) setiap field tingkat teratas."""
    runs = list(root.iter(W + "r"))
    index = 0
    while index < len(runs):
        char = runs[index].find(W + "fldChar")
        if char is None or char.get(W + "fldCharType") != "begin":
            index += 1
            continue
        depth, instr, result, in_result, cursor = 0, [], [], False, index
        while cursor < len(runs):
            char = runs[cursor].find(W + "fldChar")
            if char is not None:
                kind = char.get(W + "fldCharType")
                depth += kind == "begin"
                depth -= kind == "end"
                if depth == 0:
                    break
                if kind == "separate" and depth == 1:
                    in_result = True
            elif depth == 1:
                (result if in_result else instr).append(runs[cursor])
            cursor += 1
        yield [t for r in instr for t in r.iter(W + "instrText")], result
        index = cursor + 1


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("masuk")
    parser.add_argument("keluar")
    parser.add_argument("--ris")
    parser.add_argument("--label", action="append", default=[])
    arguments = parser.parse_args()
    records = read_ris(arguments.ris) if arguments.ris else []
    labels = [entry.split("=", 1) for entry in arguments.label]

    archive = zipfile.ZipFile(arguments.masuk)
    root = etree.fromstring(archive.read("word/document.xml"))
    filled, relabelled, unmatched = 0, 0, set()
    for instr_texts, result in fields(root):
        code = "".join(t.text or "" for t in instr_texts)
        if not code.lstrip().startswith(PREFIX.strip()):
            continue
        data = json.loads(code[code.index("{"):code.rindex("}") + 1])
        changed = False
        suffixes = []
        for citation in data["citationItems"]:
            item = citation["itemData"]
            for start, label in labels:
                if item.get("title", "").startswith(start):
                    suffixes.append(label)
            if records and not item.get("URL") and not item.get("DOI"):
                record = find(item, records)
                if record is None:
                    unmatched.add(item.get("title", "")[:50])
                    continue
                if record.get("DO"):
                    item["DOI"] = record["DO"]
                if record.get("UR"):
                    item["URL"] = record["UR"]
                changed = True
                filled += 1
        if suffixes:
            texts = [t for run in result for t in run.iter(W + "t")]
            shown = "".join(t.text or "" for t in texts)
            wanted = ", ".join(sorted(set(suffixes)))
            fixed = re.sub(r"\d{4}[a-z](, \d{4}[a-z])*", wanted, shown, count=1)
            if fixed != shown and texts:
                texts[0].text = fixed
                for text in texts[1:]:
                    text.text = ""
                relabelled += 1
                mendeley = data.setdefault("mendeley", {})
                for name in ("formattedCitation", "plainTextFormattedCitation", "previouslyFormattedCitation"):
                    mendeley[name] = fixed
                changed = True
        if changed:
            instr_texts[0].text = " " + PREFIX + json.dumps(data, ensure_ascii=False) + " "
            for text in instr_texts[1:]:
                text.text = ""

    temporary = arguments.keluar + ".tmp"
    with zipfile.ZipFile(temporary, "w", zipfile.ZIP_DEFLATED) as output:
        for info in archive.infolist():
            data = archive.read(info.filename)
            if info.filename == "word/document.xml":
                data = etree.tostring(root, xml_declaration=True, encoding="UTF-8", standalone=True)
            output.writestr(info, data)
    shutil.move(temporary, arguments.keluar)
    print(f"tautan diisi: {filled}, label diperbaiki: {relabelled}")
    for title in sorted(unmatched):
        print(f"  tidak cocok: {title}")


if __name__ == "__main__":
    main()
