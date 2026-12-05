"""Pindahkan pemisah bagian landscape yang tepat sesudah Tabel 2.1 ke sesudah Tabel 2.2 (sisipan v14)."""
import sys, zipfile, shutil, os
from lxml import etree
W="{http://schemas.openxmlformats.org/wordprocessingml/2006/main}"
path=sys.argv[1]
zin=zipfile.ZipFile(path); tmp=path+".tmp"; zout=zipfile.ZipFile(tmp,"w",zipfile.ZIP_DEFLATED)
for it in zin.infolist():
    data=zin.read(it.filename)
    if it.filename=="word/document.xml":
        r=etree.fromstring(data); b=r.find(W+"body"); items=list(b)
        txt=lambda el:"".join(x.text or "" for x in el.iter(W+"t")) + "".join(x.text or "" for x in el.iter(W+"delText"))
        cap1=next(i for i,el in enumerate(items) if el.tag==W+"p" and txt(el).startswith("Tabel 2.1 Penelitian Terdahulu") and el.find(".//"+W+"fldSimple") is None and i>250)
        sect=next(i for i in range(cap1, cap1+6) if items[i].tag==W+"p" and items[i].find(W+"pPr/"+W+"sectPr") is not None)
        cap2=next(i for i in range(sect, sect+6) if items[i].tag==W+"p" and txt(items[i]).startswith("Tabel 2.2 Perbandingan"))
        tbl2=cap2+1; assert items[tbl2].tag==W+"tbl", "tabel 2.2 tidak tepat sesudah judulnya"
        el=items[sect]; b.remove(el); b.insert(list(b).index(items[tbl2])+1, el)
        print(os.path.basename(path), ": pemisah landscape dipindah ke sesudah Tabel 2.2")
        data=etree.tostring(r, xml_declaration=True, encoding="UTF-8", standalone=True)
    zout.writestr(it,data)
zout.close(); shutil.move(tmp,path)
