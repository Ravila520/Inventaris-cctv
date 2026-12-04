from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793861297950_da0f3bb4.png')
w, h = img.size
print(f"Size: {w}x{h}")

arr = np.array(img.convert('RGB'))

# Find the blue "Camera(3)" tab
# Blue color: R < 100, G in (150, 220), B > 200 (or similar)
# Let's inspect rows from top to bottom
for y in range(0, 150, 5):
    row = arr[y, :, :]
    # check colors
    pass

# Find red pixels (highlighted "HANDAK")
red_mask = (arr[:, :, 0] > 180) & (arr[:, :, 1] < 80) & (arr[:, :, 2] < 80)
red_rows = np.where(red_mask.any(axis=1))[0]

print("Red pixel Y coords range:")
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
    print(f"Row {i}: Y min={c[0]}, max={c[1]}, center={c[2]}")

# Also find Camera(3) tab position:
# Tab background is light blue: e.g. R ~ 220-240, G ~ 235-245, B ~ 255
# or blue text: R ~ 30-70, G ~ 120-180, B ~ 220-255
tab_blue_mask = (arr[:, :, 0] < 100) & (arr[:, :, 1] > 100) & (arr[:, :, 2] > 200)
tab_rows = np.where(tab_blue_mask.any(axis=1))[0]
print("Tab blue text Y range:", tab_rows[0] if len(tab_rows) else None, tab_rows[-1] if len(tab_rows) else None)

