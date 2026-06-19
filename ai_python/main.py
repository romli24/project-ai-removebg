from fastapi import FastAPI, File, UploadFile
from fastapi.responses import StreamingResponse
from rembg import remove
import io

app = FastAPI()

# remove bg by ai
@app.post("/remove-bg")
async def remove_bg(file: UploadFile = File(...)):
    input_bytes = await file.read()
    output = remove(input_bytes)

    return StreamingResponse(io.BytesIO(output), media_type="image/png")


# remove bg by GRABCUT
@app.post("/remove-bg-grabcut")
async def remove_bg_grabcut(file: UploadFile = File(...)):
    import numpy as np
    import cv2
    import io

    contents = await file.read()
    np_arr = np.frombuffer(contents, np.uint8)
    img = cv2.imdecode(np_arr, cv2.IMREAD_COLOR)

    # ukuran gambar
    h, w = img.shape[:2]

    # mask awal
    mask = np.zeros((h, w), np.uint8)

    # model background & foreground
    bgModel = np.zeros((1, 65), np.float64)
    fgModel = np.zeros((1, 65), np.float64)

    # 🔥 bounding box (ambil hampir seluruh gambar)
    # rect = (10, 10, w - 20, h - 20)
    rect = (int(w*0.05), int(h*0.05), int(w*0.9), int(h*0.9))

    # jalankan grabcut
    cv2.grabCut(img, mask, rect, bgModel, fgModel, 5, cv2.GC_INIT_WITH_RECT)

    # buat mask final
    mask2 = np.where((mask == 2) | (mask == 0), 0, 255).astype('uint8')

    # buat alpha channel
    b, g, r = cv2.split(img)
    alpha = mask2

    rgba = cv2.merge([b, g, r, alpha])

    # encode ke PNG
    _, buffer = cv2.imencode('.png', rgba)

    return StreamingResponse(io.BytesIO(buffer.tobytes()), media_type="image/png")


# remove bg basic
@app.post("/remove-bg-basic")
async def remove_bg_basic(file: UploadFile = File(...)):
    import numpy as np
    import cv2
    import io

    contents = await file.read()
    np_arr = np.frombuffer(contents, np.uint8)

    img = cv2.imdecode(np_arr, cv2.IMREAD_COLOR)

    if img is None:
        return {"error": "Gambar tidak bisa dibaca"}

    hsv = cv2.cvtColor(img, cv2.COLOR_BGR2HSV)

    # putih
    lower = np.array([0, 0, 200])
    upper = np.array([180, 50, 255])

    # hijau
    lower = np.array([35, 50, 50])
    upper = np.array([85, 255, 255])

    mask = cv2.inRange(hsv, lower, upper)
    alpha = cv2.bitwise_not(mask)

    b, g, r = cv2.split(img)

    rgba = cv2.merge([b, g, r, alpha])

    _, buffer = cv2.imencode('.png', rgba)

    return StreamingResponse(io.BytesIO(buffer.tobytes()), media_type="image/png")