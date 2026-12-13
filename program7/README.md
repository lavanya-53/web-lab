# Program 7 – JSON Converter and SHA-256 Hash

## Aim
To convert JSON text to JavaScript objects and dates, convert JSON to CSV and CSV to JSON, and create a SHA-256 hash from text.

## Features
- Converts JSON text to readable object properties.
- Converts a JSON date value into a JavaScript Date.
- Converts an array of JSON objects into CSV text.
- Converts simple CSV text into JSON.
- Generates a SHA-256 hash of entered text.

## Technologies
- HTML
- CSS
- JavaScript
- Web Crypto API

## Files
- `program7.html` — webpage, styling, and JavaScript functions

## How to Run
Open `program7.html` using VS Code Live Server or another local web server. Enter the sample input for a method, then click its button. A local server is needed for the browser’s cryptography feature.

## Sample Inputs and Outputs

### 1. JSON to Object

**Input**
```json
{"name":"Ravi","age":20,"city":"Bangalore"}
```

**Output**
```text
name: Ravi
age: 20
city: Bangalore
```

### 2. JSON to Date

**Input**
```json
{"date":"2026-11-02"}
```

**Output**
```text
Mon Nov 02 2026 05:30:00 GMT+0530 (India Standard Time)
```

The displayed date can vary by browser and time zone.

### 3. JSON to CSV

**Input**
```json
[
  {"name":"Ravi","age":20,"city":"Bangalore"},
  {"name":"Ram","age":21,"city":"Mysore"}
]
```

**Output**
```csv
name,age,city
Ravi,20,Bangalore
Ram,21,Mysore
```

### 4. CSV to JSON

**Input**
```csv
name,age,city
Ravi,20,Bangalore
Ram,21,Mysore
```

**Output**
```json
[{"name":"Ravi","age":"20","city":"Bangalore"},{"name":"Ram","age":"21","city":"Mysore"}]
```

In this simple example, CSV values are converted to strings.

### 5. SHA-256 Hash

**Input**
```text
Hello
```

**Output**
```text
Hash: 185f8db32271fe25f561a6fc938b2e264306ec304eda518007d1764826381969
```

## Note
The supplied HTML uses the browser Web Crypto API (`crypto.subtle.digest()`). If the assignment specifically requires Node.js `crypto.createHash()`, the hash example must be implemented separately in Node.js.

## Output Screenshot
Upload a screenshot into this folder as `output.png` to display it below.

![Program 7 output](output.jpeg)
