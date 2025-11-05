import mysql.connector
import re
import cv2
import pytesseract as pyt

# Connect to the database
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="parktb"
)

c = conn.cursor()

# Define the array of indices to check
indices_to_check = [33, 32, 31, 30, 29, 28, 42, 41, 40, 39, 38, 37, 80, 81, 82, 83, 84, 85, 86, 87, 88, 101, 102, 103, 104, 105, 106, 107, 108, 109, 19, 20, 21, 22, 23, 24, 25, 26, 27, 36, 35, 34, 43, 44, 45, 18, 17, 16, 15, 14, 13, 12, 11, 10, 63, 62, 61, 79, 78, 77, 76, 75, 74, 95, 96, 97, 98, 99, 100, 9, 8, 7, 6, 5, 4, 3, 2, 1, 46, 47, 48, 49, 130, 129, 128, 127, 126, 125, 124, 123, 122, 143, 144, 145, 146, 147, 148, 149, 150, 151, 68, 69, 70, 71, 72, 73, 50, 51, 52, 53, 54, 55, 56, 57, 58, 89, 90, 91, 92, 93, 94, 121, 120, 119, 118, 117, 116, 115, 114, 113, 112, 111, 110, 59, 60, 142, 141, 140, 139, 138, 137, 136, 135, 134, 133, 132, 131]

def get_available_index():
    for index in indices_to_check:
        c.execute("SELECT s_ID FROM pslot WHERE s_ID = %s AND s_status = 'Available'", (index,))
        result = c.fetchone()
        if result:
            # Update the status to 'Occupied'
            update_slot_status(index, 'Occupied')
            return index
    return None

def update_slot_status(s_id, status):
    c.execute("UPDATE pslot SET s_status = %s WHERE s_ID = %s", (status, s_id))
    conn.commit()

# Start webcam
cap = cv2.VideoCapture(0)

while True:
    # Capture frame-by-frame
    ret, frame = cap.read()

    # Convert the frame to grayscale
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)

    # Use Tesseract to perform OCR on the grayscale frame
    pyt.pytesseract.tesseract_cmd = "C:\\Users\\althro\\AppData\\Local\\Programs\\Tesseract-OCR\\tesseract"
    text = pyt.image_to_string(gray)

    # Define regular expression patterns to match license plate numbers
    plate_number_pattern_ph = r'\b[A-Z]{3}\s[0-9]{3}\b'
    plate_num_car = r'\b[A-Z]{3}\s[0-9]{4}\b'
    plate_number_pattern_ph_motorcycle = r'\b[A-Z]{3}[0-9]{3}\b'

    # Find all occurrences of the patterns in the OCR result
    plate_numbers = re.findall(plate_number_pattern_ph, text)
    plate_numbers1 = re.findall(plate_num_car, text)
    plate_numbers_motorcycle = re.findall(plate_number_pattern_ph_motorcycle, text)

    # Combine all plate numbers into one list for processing
    all_plate_numbers = plate_numbers + plate_numbers1 + plate_numbers_motorcycle

    # Check each recognized plate number
    for plate_number in all_plate_numbers:
        # Check if the plate number exists in the database with status OUT
        c.execute("SELECT * FROM precord WHERE plate_no = %s", (plate_number,))
        result = c.fetchone()

        if result:
            if result[2] == 'OUT':
                # Plate number exists in the database with status OUT
                c.execute("UPDATE precord SET status = 'IN' WHERE plate_no = %s", (plate_number,))
                print("Welcome Back Plate number [", plate_number, "]")
                conn.commit()
            else:
                print("Plate number [", plate_number,"] already exists")
        else:
            # Plate number does not exist in the database, get an available index
            available_index = get_available_index()
            if available_index is not None:
                c.execute("INSERT INTO precord (plate_no, s_ID) VALUES (%s, %s)", (plate_number, available_index))
                print("New Plate number [", plate_number, "] inserted with index [", available_index, "]")
                conn.commit()
            else:
                print("No available slot for Plate number [", plate_number, "]")

    # Display the frame
    cv2.imshow('frame', frame)

    # Break the loop if 'q' is pressed
    if cv2.waitKey(1) & 0xFF == ord('q'):
        break

# Release the webcam and close OpenCV windows
cap.release()
cv2.destroyAllWindows()
conn.close()
