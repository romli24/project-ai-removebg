from fastapi import FastAPI, File, UploadFile
from fastapi.responses import StreamingResponse
from rembg import remove
import io

app = FastAPI()

# =====================================================
# REMOVE BACKGROUND MENGGUNAKAN AI (U²-Net)
# =====================================================
#
# Metode ini menggunakan library rembg yang
# memanfaatkan model deep learning U²-Net.
#
# Cara kerja:
# 1. Menerima gambar dari user
# 2. Membaca gambar dalam bentuk byte
# 3. Mengirim gambar ke model AI
# 4. AI melakukan segmentasi objek
# 5. Menghasilkan PNG transparan
#
# Kelebihan:
# - Akurasi tinggi
# - Detail rambut lebih baik
# - Dapat menangani background kompleks
#
# Kekurangan:
# - Membutuhkan resource lebih besar
# - Waktu proses lebih lama
#
# =====================================================

@app.post("/remove-bg")
async def remove_bg(file: UploadFile = File(...)):

    # membaca file upload menjadi bytes
    input_bytes = await file.read()

    # proses segmentasi menggunakan model AI
    output = remove(input_bytes)

    # mengembalikan hasil PNG transparan
    return StreamingResponse(
        io.BytesIO(output),
        media_type="image/png"
    )


# =====================================================
# REMOVE BACKGROUND MENGGUNAKAN GRABCUT
# =====================================================
#
# GrabCut merupakan algoritma segmentasi citra
# berbasis Graph Cut dan Gaussian Mixture Model.
#
# Cara kerja:
# 1. Membuat area objek menggunakan bounding box
# 2. Mengklasifikasikan foreground dan background
# 3. Melakukan iterasi segmentasi
# 4. Membuat mask objek
# 5. Menghasilkan PNG transparan
#
# Kelebihan:
# - Tidak bergantung warna tertentu
# - Cocok untuk berbagai background
#
# Kekurangan:
# - Detail rambut kurang rapi
# - Tepi objek terkadang kasar
#
# =====================================================

@app.post("/remove-bg-grabcut")
async def remove_bg_grabcut(file: UploadFile = File(...)):

    import numpy as np
    import cv2
    import io

    # membaca file upload
    contents = await file.read()

    # mengubah bytes menjadi array numpy
    np_arr = np.frombuffer(contents, np.uint8)

    # decode menjadi gambar OpenCV
    img = cv2.imdecode(
        np_arr,
        cv2.IMREAD_COLOR
    )

    # mengambil ukuran gambar
    h, w = img.shape[:2]

    # membuat mask awal
    mask = np.zeros((h, w), np.uint8)

    # model background
    bgModel = np.zeros((1, 65), np.float64)

    # model foreground
    fgModel = np.zeros((1, 65), np.float64)

    # bounding box
    # area tengah diasumsikan objek utama
    rect = (
        int(w * 0.05),
        int(h * 0.05),
        int(w * 0.9),
        int(h * 0.9)
    )

    # menjalankan algoritma GrabCut
    cv2.grabCut(
        img,
        mask,
        rect,
        bgModel,
        fgModel,
        5,
        cv2.GC_INIT_WITH_RECT
    )

    # menghasilkan mask final
    mask2 = np.where(
        (mask == 2) | (mask == 0),
        0,
        255
    ).astype('uint8')

    # memisahkan channel RGB
    b, g, r = cv2.split(img)

    # menjadikan mask sebagai alpha
    alpha = mask2

    # menggabungkan RGB + alpha
    rgba = cv2.merge([
        b,
        g,
        r,
        alpha
    ])

    # encode menjadi PNG
    _, buffer = cv2.imencode(
        '.png',
        rgba
    )

    # mengembalikan hasil
    return StreamingResponse(
        io.BytesIO(buffer.tobytes()),
        media_type="image/png"
    )


# =====================================================
# REMOVE BACKGROUND MENGGUNAKAN COLOR THRESHOLDING
# =====================================================
#
# Metode ini menggunakan segmentasi warna HSV.
#
# Cara kerja:
# 1. Konversi gambar ke HSV
# 2. Menentukan rentang warna background
# 3. Membuat mask berdasarkan warna
# 4. Mengubah mask menjadi alpha channel
# 5. Menghasilkan PNG transparan
#
# Kelebihan:
# - Sangat cepat
# - Ringan
# - Implementasi sederhana
# - Murni hasil coding sendiri
#
# Kekurangan:
# - Hanya cocok untuk background tertentu
# - Tidak cocok untuk background kompleks
#
# =====================================================

@app.post("/remove-bg-basic")
async def remove_bg_basic(file: UploadFile = File(...)):

    import numpy as np
    import cv2
    import io

    # membaca file upload
    contents = await file.read()

    # mengubah bytes menjadi array
    np_arr = np.frombuffer(
        contents,
        np.uint8
    )

    # decode gambar
    img = cv2.imdecode(
        np_arr,
        cv2.IMREAD_COLOR
    )

    # validasi gambar
    if img is None:
        return {
            "error": "Gambar tidak bisa dibaca"
        }

    # konversi BGR ke HSV
    hsv = cv2.cvtColor(
        img,
        cv2.COLOR_BGR2HSV
    )

    # ===================================
    # DETEKSI WARNA BACKGROUND
    # ===================================

    # rentang warna hijau
    lower = np.array([
        35,
        50,
        50
    ])

    upper = np.array([
        85,
        255,
        255
    ])

    # membuat mask
    mask = cv2.inRange(
        hsv,
        lower,
        upper
    )

    # membalik mask
    alpha = cv2.bitwise_not(mask)

    # memisahkan RGB
    b, g, r = cv2.split(img)

    # menggabungkan RGB + alpha
    rgba = cv2.merge([
        b,
        g,
        r,
        alpha
    ])

    # encode PNG
    _, buffer = cv2.imencode(
        '.png',
        rgba
    )

    # mengembalikan hasil
    return StreamingResponse(
        io.BytesIO(buffer.tobytes()),
        media_type="image/png"
    )