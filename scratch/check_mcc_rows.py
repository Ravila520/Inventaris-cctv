import numpy as np
from PIL import Image

arr = np.array(Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793865704303_1b68fae7.png').convert('RGB'))
red_mask = (arr[:, :, 0] > 180) & (arr[:, :, 1] < 80) & (arr[:, :, 2] < 80)
red_rows = np.where(red_mask.any(axis=1))[0]

clusters = []
curr = []
for y in red_rows:
    if not curr or y == curr[-1] + 1:
        curr.append(y)
    else:
        clusters.append((curr[0], curr[-1], int(np.mean(curr))))
        curr = [y]
if curr:
    clusters.append((curr[0], curr[-1], int(np.mean(curr))))

for i, c in enumerate(clusters):
    print(f"Row {i}: Y center={c[2]}")

