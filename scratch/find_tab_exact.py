from PIL import Image
import numpy as np

crop = Image.open('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/real_list.png').convert('RGB')
arr = np.array(crop)
# Find the blue text or background of Camera(2) tab:
# Inside crop (X=0..170, Y=0..110)
# Tab "Camera(2)" is on top
for y in range(0, 50, 2):
    # Check if there is blue
    row = arr[y, 5:60, :]
    blue_pixels = np.where((row[:, 2] > 180) & (row[:, 0] < 100))[0]
    if len(blue_pixels) > 0:
        print(f"Tab at crop Y={y} (global Y={y+50}): count={len(blue_pixels)}")

