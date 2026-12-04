from PIL import Image
import numpy as np

crop = Image.open('c:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/scratch/real_list.png').convert('RGB')
arr = np.array(crop)

# Let's find rows where there are red pixels (search highlight)
# Or where there is text (variance along X > threshold)
for y in range(0, arr.shape[0], 2):
    row = arr[y, 10:140, :]
    std = row.std()
    # Check if there is text in this row
    if std > 25:
        # Check mean color
        print(f"Global Y={y+50}: std={std:.1f}, mean={row.mean():.1f}")

