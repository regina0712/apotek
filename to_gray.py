import cv2
from matplotlib import pyplot as plt
import numpy as np
import pandas as pd   


img_rgb = cv2.imread("Jamur.jpeg")


gray = cv2.cvtColor(img_rgb, cv2.COLOR_BGR2GRAY)


gray_custom = np.dot(img_rgb[...,:3], [0.5, 0.3, 0.4]).astype(np.uint8)


plt.subplot(1,3,1)
plt.title("RGB")
plt.imshow(cv2.cvtColor(img_rgb, cv2.COLOR_BGR2RGB))  
plt.axis("off")


plt.subplot(1,3,2)
plt.title("Grayscale OpenCV")
plt.imshow(gray, cmap="gray")
plt.axis("off")


plt.subplot(1,3,3)
plt.title("Grayscale Custom")
plt.imshow(gray_custom, cmap="gray")
plt.axis("off")

plt.show()


print("Nilai pixel RGB:")
print(img_rgb)
print("\nNilai pixel Grayscale :")
print(gray)


with pd.ExcelWriter("pixel_values.xlsx") as writer:

    pd.DataFrame(
        img_rgb.reshape(-1, img_rgb.shape[-1]),
        columns=["R", "G", "B"]
    ).to_excel(writer, sheet_name="RGB", index=False)


    pd.DataFrame(
        gray.reshape(-1, 1),
        columns=["Gray"]
    ).to_excel(writer, sheet_name="Grayscale", index=False)

print("Array RGB & Grayscale berhasil disimpan ke pixel_values.xlsx")