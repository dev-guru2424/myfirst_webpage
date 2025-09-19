<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
    $place   = $_POST['place'];
    $date    = $_POST['date'];
    $meal    = $_POST['meal'];
    $persons = $_POST['persons'];
    $phoneNumber = "917598832886";
    $message = "Hello, I would like to book catering service.%0A";
    $message .= "📍 Place: $place%0A";
    $message .= "📅 Date: $date%0A";
    $message .= "🍽️ Meal: $meal%0A";
    $message .= "👥 Persons: $persons";
    $url = "https://wa.me/$phoneNumber?text=$message";
    header("Location: $url");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catering Service Booking</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 350px;
      animation: fadeIn 1s ease-in-out;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #ff5733;
      animation: slideDown 1s ease;
    }
    label {
      font-weight: 600;
      display: block;
      margin: 10px 0 5px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
      transition: 0.3s;
    }
    input:focus, select:focus {
      border-color: #ff5733;
      box-shadow: 0 0 8px rgba(255,87,51,0.5);
      outline: none;
    }
    button {
      width: 100%;
      padding: 12px;
      border: none;
      background: #ff5733;
      color: #fff;
      font-size: 16px;
      border-radius: 12px;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }
    button:hover {
      background: #e94e2e;
      transform: scale(1.05);
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: scale(0.9);}
      to {opacity: 1; transform: scale(1);}
    }
    @keyframes slideDown {
      from {transform: translateY(-30px); opacity: 0;}
      to {transform: translateY(0); opacity: 1;}
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Book Catering</h2>
    <form method="post">
      <label>Place</label>
      <input type="text" name="place" placeholder="Enter place" required>

      <label>Date</label>
      <input type="date" name="date" required>

      <label>Meal Type</label>
      <select name="meal" required>
        <option value="">-- Select --</option>
        <option>Breakfast</option>
        <option>Lunch</option>
        <option>Dinner</option>
      </select>

      <label>No. of Persons</label>
      <input type="number" name="persons" placeholder="e.g. 100" min="1" required>

      <button type="submit">Book via WhatsApp</button>
    </form>
  </div>
</body>
</html>
