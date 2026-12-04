from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg').convert('RGB')
arr = np.array(img)

# Sample along column X=240, from Y=40 to 200
for y in range(40, 200, 4):
    print(f"y={y}: rgb={arr[y, 240]}")

