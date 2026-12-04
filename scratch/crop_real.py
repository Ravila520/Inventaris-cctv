from PIL import Image
import numpy as np

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg').convert('RGB')
arr = np.array(img)

# Let's crop X=175 to 345, Y=50 to 160
crop = img.crop((175, 50, 345, 160))
crop.save('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/real_list.png')
print("real_list.png saved!")

