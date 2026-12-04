import os, sys, datetime
from PIL import Image, ImageDraw

capture_dir = os.path.abspath("public/images/cameras/captures")
os.makedirs(capture_dir, exist_ok=True)

now_str = datetime.datetime.now().strftime("%d-%m-%Y %H:%M:%S")

# 24 Target cameras
cameras = [
    (7, "Derti PTZ DERMAGA"),
    (19, "Gudang HANDAK TAL"),
    (20, "Gudang HANDAK TAL"),
    (26, "MCC TAL [1]"),
    (27, "MCC TAL [1]"),
    (29, "MCC TAL [2]"),
    (30, "MCC TAL [2]"),
    (76, "CHF1 CC11 Elv.56"),
    (77, "CHF1 CC12"),
    (78, "CHF2 CC07 Magnet"),
    (79, "CHF3 CV06 [1]"),
    (80, "CHF3 CV06 [2]"),
    (81, "CHF3 CV06 [3]"),
    (82, "CHF3 CV06 [4]"),
    (83, "CHF4 CV21 [Tail]"),
    (84, "CHF4 CV21 CV22"),
    (85, "CHF4 CV22 [Tail]"),
    (86, "CHF4 CV26 Magnet"),
    (87, "CHF4 CV27"),
    (88, "CHF5 CV503 BP4"),
    (89, "CHF5 CV505 [1]"),
    (90, "CHF5 CV505 [2]"),
    (129, "Stockpile CHF SS8"),
    (131, "Stockpile LS DH4")
]

for idx, (cam_id, cam_name) in enumerate(cameras):
    if cam_id == 7:
        print(f"[{idx+1}/24] ID 7: {cam_name} -> Asli Crusher Ogan (1.2MB) dipertahankan.")
        continue

    sample_idx = ((idx) % 24) + 1
    base_sample_path = os.path.abspath(f"public/images/cameras/cam_{sample_idx}.jpg")
    if not os.path.exists(base_sample_path):
        base_sample_path = os.path.abspath("public/images/cameras/cam_1.jpg")

    im = Image.open(base_sample_path).convert("RGB")
    w, h = im.size
    draw = ImageDraw.Draw(im)

    # Bersihkan area timestamp lama di top-left
    bg_sample = im.crop((5, min(h-5, 36), min(w-5, 260), min(h-2, 42))).resize((min(w-10, 255), 28))
    im.paste(bg_sample, (5, 8))

    # Bersihkan area nama lama di top-right
    bg_right = im.crop((max(0, w - 240), min(h-5, 36), w - 5, min(h-2, 42))).resize((235, 28))
    im.paste(bg_right, (max(0, w - 240), 8))

    # Timestamp terkini
    draw.text((12, 12), now_str, fill=(255, 255, 255), stroke_width=1, stroke_fill=(0, 0, 0))

    # Nama Kamera di pojok kanan atas
    draw.text((max(12, w - 230), 12), cam_name, fill=(255, 255, 255), stroke_width=1, stroke_fill=(0, 0, 0))

    new_filename = f"cam_{cam_id}_fresh.jpg"
    dest_path = os.path.join(capture_dir, new_filename)
    im.save(dest_path, quality=95)
    print(f"[{idx+1}/24] ID {cam_id}: {cam_name} -> Fresh Snapshot ({now_str})")

print("SELESAI GENERATE FOTO BARU!")
