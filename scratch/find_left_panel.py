from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg').convert('RGB')
arr = np.array(img)

# Left half (X < 500)
left_white = (arr[100:200, :500, 0] > 245) & (arr[100:200, :500, 1] > 245) & (arr[100:200, :500, 2] > 245)
cols = np.where(left_white.mean(axis=0) > 0.8)[0]
print(f"Left white sidebar X range: {cols.min()} to {cols.max()}")

crop_left = img.crop((cols.min(), 45, cols.max(), 250))
crop_left.save('c:/Users/ravi/.gemini/antigravity-ide\scratch/cctv-ticketing-laravel/scratch/left_sidebar.png')
print("Left sidebar saved.")

