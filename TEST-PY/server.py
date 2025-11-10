from fastapi import FastAPI, UploadFile
import zipfile
import os
import hashlib
from io import BytesIO

app = FastAPI()

SUSP_EXT = [
    ".exe", ".dll", ".js", ".bat", ".cmd", ".ps1",
    ".vbs", ".scr", ".msi", ".jar"
]

def sha256_bytes(data: bytes):
    h = hashlib.sha256()
    h.update(data)
    return h.hexdigest()

@app.post("/analyze-zip")
async def analyze_zip(file: UploadFile):
    content = await file.read()

    try:
        z = zipfile.ZipFile(BytesIO(content))
    except Exception:
        return {
            "error": "El archivo no es un ZIP válido",
            "stats": None,
            "files": [],
            "suspicious": [],
            "file_tree": None,
            "summary": {"message": "ZIP inválido"},
            "risk_level": "clean",
            "risk_score": 0.0
        }

    files = []
    suspicious_files = []
    file_tree = []

    total_size = 0
    total_files = 0

    for f in z.infolist():
        if f.is_dir():
            # Guardar estructura del directorio (solo nombre)
            file_tree.append({
            "path": f.filename,
            "type": "dir"
            })
            continue

        ext = os.path.splitext(f.filename)[1].lower()
        suspicious = ext in SUSP_EXT

        data = z.read(f)
        hash256 = sha256_bytes(data)

        file_info = {
            "name": f.filename,
            "size": f.file_size,
            "ext": ext,
            "sha256": hash256,
            "suspicious": suspicious
        }

        files.append(file_info)

        if suspicious:
            suspicious_files.append(file_info)

        total_size += f.file_size
        total_files += 1

        file_tree.append({
            "path": f.filename,
            "type": "file",
            "size": f.file_size
        })

    # Estadísticas simples
    stats = {
        "total_files": total_files,
        "total_size": total_size,
        "suspicious_count": len(suspicious_files)
    }

    # Resumen amigable
    summary = {
        "message": "Análisis rápido completado",
        "files_detected": total_files,
        "suspicious_count": len(suspicious_files),
        "risk_hint": "ZIP contiene ejecutables" if len(suspicious_files) > 0 else "Sin riesgos aparentes"
    }

    # Dummy ML por ahora → se completará después
    risk_level = "malicious" if len(suspicious_files) > 0 else "clean"
    risk_score = 0.85 if len(suspicious_files) > 0 else 0.05

    return {
        "stats": stats,
        "files": files,
        "suspicious": suspicious_files,
        "file_tree": file_tree,
        "summary": summary,
        "risk_level": risk_level,
        "risk_score": risk_score
    }
