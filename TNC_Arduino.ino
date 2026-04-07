//Library
#include <DHT.h>
#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>

// Definisi pin
#define LampuKamarMandi D2
#define LampuKamar D3
#define pin_Fan D4
#define pin_Fan1 D5
#define SensorIr D6
#define DHTPIN D8
#define DHTTYPE DHT11
#define pin_Gas A0

DHT dht(DHTPIN, DHTTYPE);

// WiFi
const char* ssid = "Camon ou";
const char* pass = "camon1234";

// Host
const char* host = "10.222.72.6";

bool status1 = 0;
const int ambangGas = 300;

void setup() {
  Serial.begin(9600);
  dht.begin();

  WiFi.hostname("WeMosD1R1");
  WiFi.begin(ssid, pass);
  while (WiFi.status() != WL_CONNECTED) {
    Serial.print(".");
    delay(500);
  }
  Serial.println("Connected");

  pinMode(SensorIr, INPUT);
  pinMode(LampuKamarMandi, OUTPUT); //digitalWrite(LampuKamarMandi, 1);
  pinMode(LampuKamar, OUTPUT); //digitalWrite(LampuKamar, 1);
  pinMode(pin_Fan, OUTPUT); //digitalWrite(pin_Fan, 1);
  pinMode(pin_Fan1, OUTPUT); //digitalWrite(pin_Fan1, 1);
}

void loop() {
  float suhu = dht.readTemperature();
  int kelembapan = dht.readHumidity();
  int gas = analogRead(pin_Gas);

  Serial.println("Suhu : " + String(suhu));
  Serial.println("Kelembapan : " + String(kelembapan));
  Serial.println("Kadar Gas : " + String(gas));
  Serial.println("");

  if (digitalRead(SensorIr) == LOW) {
    status1 = !status1;
    digitalWrite(LampuKamarMandi, status1);
    delay(300);
  }

  WiFiClient client;
  if (!client.connect(host, 80)) {
    Serial.println("Connection Failed");
    return;
  }

  // Baca mode: auto/manual
  // String mode = "auto";
  // HTTPClient httpMode;
  // httpMode.begin(client, String("http://") + host + "/Web_Control_Monitor_IOT-main/readmode.php");
  // httpMode.GET();
  // mode = httpMode.getString();
  // mode.trim(); // hapus spasi/enter
  // httpMode.end();

  // Serial.println("Mode: " + mode);

  
    if (suhu >= 30.0) {
      digitalWrite(pin_Fan, LOW);
      Serial.println("Kipas Nyala (Auto)");
    } else {
      digitalWrite(pin_Fan, HIGH);
      Serial.println("Kipas Mati (Auto)");
      Serial.println("");
    }
  
    // HTTPClient httpFanManual;
    // httpFanManual.begin(client, String("http://") + host + "/Web_Control_Monitor_IOT-main/bacalamp1.php");
    // httpFanManual.GET();
    // String fanStatus = httpFanManual.getString();
    // httpFanManual.end();

    // Serial.println("Fan (Manual) Status: " + fanStatus);
    // digitalWrite(pin_Fan, fanStatus.toInt());
  

  // Kipas tambahan jika gas tinggi
  if (gas >= ambangGas) {
    Serial.println("!!! GAS TINGGI TERDETEKSI !!!");
    digitalWrite(pin_Fan1, LOW);  // Nyalakan kipas ventilasi
    Serial.println("Kipas Nyala Gas (Auto)");
  } else {
    digitalWrite(pin_Fan1, HIGH);
    Serial.println("Kipas Mati Gas (Auto)");
    Serial.println("");
  }

  // Kirim data ke server
  HTTPClient http;
  String linkSensor = "http://" + String(host) + "/TNC_Net/kirimnilai.php?suhu=" + String(suhu) + "&kelembapan=" + String(kelembapan) + "&gas=" + String(gas);
  http.begin(client, linkSensor);
  http.GET();
  String respon = http.getString();
  Serial.println(respon);
  http.end();

    // Kirim data ke server
  // HTTPClient http;
  // String linkSensor = "http://" + String(host) + "/Web_Control_Monitor_IOT-main/kirimnilai.php?suhu=" + String(suhu) + "&kelembapan=" + String(kelembapan) + "&gas=" + String(gas);
  // http.begin(client, linkSensor);
  // http.GET();
  // String respon = http.getString();
  // Serial.println(respon);
  // http.end();

  // Baca status lampu dari web
  HTTPClient httpLampu1;
  httpLampu1.begin(client, String("http://") + host + "/TNC_Net/bacalamp1.php");
  httpLampu1.GET();
  String responseLampu1 = httpLampu1.getString();
  httpLampu1.end();
  Serial.println("Lampu Status: " + responseLampu1);
  digitalWrite(LampuKamar, responseLampu1.toInt());
  Serial.println("");

  delay(5000);
}
