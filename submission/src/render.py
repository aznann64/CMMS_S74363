#!/usr/bin/env python3
"""Render all submission HTML sources to print-ready PDFs with WeasyPrint."""
import sys, os, glob
from weasyprint import HTML
from pypdf import PdfReader

SRC = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.dirname(SRC)

# Deliverable filenames required by the submission brief.
NAME_MAP = {
    "D1_Hosted_System": "S74363_MNA4003_D1_Hosted_System",
    "SUBMISSION_MANIFEST_D1_D7": "SUBMISSION_MANIFEST_D1_D7",
}

def render(name=None):
    files = sorted(glob.glob(os.path.join(SRC, "*.html")))
    if name:
        files = [f for f in files if name in os.path.basename(f)]
    results = []
    for f in files:
        base = os.path.splitext(os.path.basename(f))[0]
        out = os.path.join(OUT, NAME_MAP.get(base, base) + ".pdf")
        HTML(filename=f, base_url=SRC).write_pdf(out)
        pages = len(PdfReader(out).pages)
        size = os.path.getsize(out)
        results.append((os.path.basename(out), pages, size))
        print(f"  OK  {os.path.basename(out):52s} {pages:3d} pages  {size/1024:8.1f} KB")
    return results

if __name__ == "__main__":
    print("Rendering submission PDFs ->", OUT)
    render(sys.argv[1] if len(sys.argv) > 1 else None)
    print("done")
