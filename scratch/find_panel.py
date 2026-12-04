from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg').convert('RGB')
arr = np.array(img)

# Find the white sidebar container:
# It's a vertical white stripe (X around 170 to 350, Y around 50 to 500)
# Let's find columns where pixels are white (R>245, G>245, B>245) from Y=100 to 200
white_mask = (arr[100:200, :, 0] > 245) & (arr[100:200, :, 1] > 245) & (arr[100:200, :, 2] > 245)
white_cols = np.where(white_mask.mean(axis=0) > 0.8)[0]
print(f"White panel X range: {white_cols.min()} to {white_cols.max()}")

# Now let's crop the ENTIRE white panel:
x1, x2 = white_cols.min(), white_cols.max()
crop_panel = img.crop((x1, 50, x2, 300))
crop_panel.save('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/panel_full.png')
print(f"Panel saved: X={x1}..{x2}, Y=50..300")

