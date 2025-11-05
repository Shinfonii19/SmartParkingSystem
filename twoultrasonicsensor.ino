// Define pins for the ultrasonic senso rs
const int trigPin1 = 8;
const int echoPin1 = 9 ;
const int trigPin2 = 10;
const int echoPin2 = 11;

// Define pins for the LEDs
const int greenLed1 = 2;
const int redLed1 = 3;
const int greenLed2 = 4;
const int redLed2 = 5;

// Variable to store the duration of the ultrasonic pulse
long duration1, duration2;
// Variable to store the distance calculated from the pulse duration
int distance1, distance2;

// Threshold distance (in centimeters) to trigger the LEDs
const int threshold = 5;

void setup() {
  // Initialize serial communication
  Serial.begin(9600);
  
  // Set up the ultrasonic sensor pins
  pinMode(trigPin1, OUTPUT);
  pinMode(echoPin1, INPUT);
  pinMode(trigPin2, OUTPUT);
  pinMode(echoPin2, INPUT);
  
  // Set up the LED pins
  pinMode(greenLed1, OUTPUT);
  pinMode(redLed1, OUTPUT);
  pinMode(greenLed2, OUTPUT);
  pinMode(redLed2, OUTPUT);
}

void loop() {
  // Read distance from the first ultrasonic sensor
  distance1 = getDistance(trigPin1, echoPin1);
  // Read distance from the second ultrasonic sensor
  distance2 = getDistance(trigPin2, echoPin2);

  // Check if the first sensor detects an object within the threshold distance
  if (distance1 < threshold) {
    // Turn on red LED 1 and turn off green LED 1
    digitalWrite(greenLed1, LOW);
    digitalWrite(redLed1, HIGH);
  } else {
    // Turn on green LED 1 and turn off red LED 1
    digitalWrite(greenLed1, HIGH);
    digitalWrite(redLed1, LOW);
  }

  // Check if the second sensor detects an object within the threshold distance
  if (distance2 < threshold) {
    // Turn on red LED 2 and turn off green LED 2
    digitalWrite(greenLed2, LOW);
    digitalWrite(redLed2, HIGH);
  } else {
    // Turn on green LED 2 and turn off red LED 2
    digitalWrite(greenLed2, HIGH);
    digitalWrite(redLed2, LOW);
  }

  // Print distances to the Serial Monitor for debugging
  Serial.print("Distance1: ");
  Serial.print(distance1);
  Serial.print(" cm, Distance2: ");
  Serial.println(distance2);

  // Wait a bit before the next loop
  delay(100);
}

int getDistance(int trigPin, int echoPin) {
  // Send a 10 microsecond pulse to trigger the sensor
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);
  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);
  digitalWrite(trigPin, LOW);

  // Read the pulse duration from the echo pin
  long duration = pulseIn(echoPin, HIGH);

  // Calculate the distance in centimeters
  int distance = duration * 0.034 / 2;

  return distance;
}
