from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg')
w, h = img.size
print(f"Full Screenshot size: {w}x{h}")

arr = np.array(img.convert('RGB'))

# Find the red highlight in the sidebar (Stockpile 3 BANKO text is red!)
# Search highlight is red: R > 180, G < 80, B < 80
# In the left sidebar: x < 350, y between 40 and 250
sidebar = arr[40:250, 0:350, :]
red_mask = (sidebar[:, :, 0] > 180) & (sidebar[:, :, 1] < 80) & (sidebar[:, :, 2] < 80)

y_coords, x_coords = np.where(red_mask)
if len(y_coords) > 0:
    print(f"Red text X range: {x_coords.min()} to {x_coords.max()}")
    print(f"Red text Y range (global): {y_coords.min() + 40} to {y_coords.max() + 40}")
    
    # Cluster by Y to see row centers
    clusters = []
    curr = []
    for y in np.unique(y_coords + 40):
        if not curr or y == curr[-1] + 1:
            curr.append(y)
        else:
            clusters.append((curr[0], curr[-1], int(np.mean(curr))))
            curr = [y]
    if curr:
        clusters.append((curr[0], curr[-1], int(np.mean(curr))))
    for i, c in enumerate(clusters):
        print(f"Row {i}: Y center = {c[2]}")
else:
    print("No red pixels in sidebar?")

