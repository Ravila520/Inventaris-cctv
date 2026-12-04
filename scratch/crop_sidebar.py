from PIL import Image

img = Image.open('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793932590925_36e10baa.jpg')
# Crop the left sidebar from (0, 0) to (350, 250)
crop = img.crop((150, 40, 350, 250))
crop.save('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/sidebar_crop.png')
print("Cropped sidebar saved.")

