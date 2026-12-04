import numpy as np
from PIL import Image

arr = np.array(Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793865704303_1b68fae7.png').convert('RGB'))
for y in range(35, 75):
    mean_color = arr[y, 25:90, :].mean(axis=0)
    if y % 3 == 0:
        print(f"y={y}: mean={mean_color}")

