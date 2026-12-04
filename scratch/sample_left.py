from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg').convert('RGB')
arr = np.array(img)

# Print colors along y=100 from x=0 to 350 with step of 20
for x in range(0, 350, 20):
    print(f"x={x}: rgb={arr[100, x]}")

