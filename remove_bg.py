from PIL import Image
import sys

def remove_white_bg(image_path, threshold=240):
    try:
        img = Image.open(image_path)
        img = img.convert('RGBA')
        data = img.getdata()
        new_data = []
        
        for item in data:
            # Check if the pixel is near white
            if item[0] >= threshold and item[1] >= threshold and item[2] >= threshold:
                # Change near-white to transparent
                new_data.append((255, 255, 255, 0))
            else:
                new_data.append(item)
                
        img.putdata(new_data)
        img.save(image_path, 'PNG')
        print(f"Successfully processed {image_path}")
    except Exception as e:
        print(f"Error: {e}")

if __name__ == '__main__':
    remove_white_bg('C:\\Users\\isnai\\Herd\\klinikq\\public\\images\\logo.png')
