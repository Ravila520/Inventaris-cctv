from PIL import Image
import numpy as np

crop = Image.open('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/sidebar_crop.png').convert('RGB')
arr = np.array(crop)
# The crop is from global X=150 to 350, global Y=40 to 250
# Let's inspect where the text and tabs are
# The Camera(2) tab has blue text or blue background
# Let's find any blue pixels in the crop
blue_mask = (arr[:, :, 2] > 180) & (arr[:, :, 0] < 120) & (arr[:, :, 1] < 180)
y_b, x_b = np.where(blue_mask)
if len(y_b) > 0:
    print(f"Blue in crop: Y global={y_b.min() + 40} to {y_b.max() + 40}, X global={x_b.min() + 150} to {x_b.max() + 150}")

# Also find dark text (RGB < 80)
dark_mask = (arr[:, :, 0] < 80) & (arr[:, :, 1] < 80) & (arr[:, :, 2] < 80)
# Group by Y
y_dark = np.where(dark_mask.any(axis=1))[0] + 40
clusters = []
curr = []
for y in np.unique(y_dark):
    if not curr or y == curr[-1] + 1:
        curr.append(y)
    else:
        clusters.append((curr[0], curr[-1], int(np.mean(curr))))
        curr = [y]
if curr:
    clusters.append((curr[0], curr[-1], int(np.mean(curr))))

for i, c in enumerate(clusters):
    print(f"Dark text row {i}: Y={c[2]} (range {c[0]}-{c[1]})")

