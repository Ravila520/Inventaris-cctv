from PIL import Image
import numpy as np

crop = Image.open('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/real_list.png').convert('RGB')
arr = np.array(crop)

# Let's check non-white pixels in real_list.png
non_white = np.where(arr.mean(axis=2) < 230)
y_min, y_max = non_white[0].min(), non_white[0].max()
x_min, x_max = non_white[1].min(), non_white[1].max()
print(f"Non-white crop Y: {y_min} to {y_max} (Global Y: {y_min+50} to {y_max+50})")
print(f"Non-white crop X: {x_min} to {x_max} (Global X: {x_min+175} to {x_max+175})")

# Let's inspect row by row
for y in range(y_min, y_max, 5):
    line = arr[y, :, :]
    dark = np.where(line.mean(axis=1) < 200)[0]
    if len(dark) > 0:
        print(f"Crop Y={y} (Global Y={y+50}): dark pixels at X={dark.min()}..{dark.max()}")

