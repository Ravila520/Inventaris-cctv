from PIL import Image
import numpy as np

arr = np.array(Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793861297950_da0f3bb4.png').convert('RGB'))

# Let's inspect rows 30 to 80 to see where the tab "Camera(3)" is
for y in range(30, 80):
    # Check if there is background color of tab (light blue / gray)
    row = arr[y, 25:90, :] # tab area
    # print mean color
    mean_color = row.mean(axis=0)
    # print when color changes
    if y % 5 == 0:
        print(f"y={y}: mean={mean_color}")

