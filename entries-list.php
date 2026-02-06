<?php
$jsonFile = 'entries.json';
if (!file_exists($jsonFile))
  file_put_contents($jsonFile, '[]');
$entries = json_decode(file_get_contents($jsonFile), true);
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approved Entries</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="assets/img/logo.png" type="image/x-icon">
  <style>
    body {
      background: #f9fafb;
    }

    .navbar {
      background: #0b3f30;
    }

    .navbar-brand {
      color: #f4b63a !important;
    }

    th {
      background: #0b3f30;
      color: #f4b63a;
    }
    /* Countdown Section */
    
    .countdown {
        text-align: center;
    }
    
    .countdown-title {
        color: #f4b63a;
        font-weight: 700;
        font-size: 2rem;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
    }
    
    #timer {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px;
    }
    
    .time-box {
        background-color: rgba(255, 255, 255, 0.1);
        border: 2px solid #f4b63a;
        border-radius: 15px;
        padding: 25px 35px;
        min-width: 130px;
        box-shadow: 0 0 15px rgba(244, 182, 58, 0.6);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .time-box:hover {
        transform: scale(1.08);
        box-shadow: 0 0 25px rgba(244, 182, 58, 0.9);
    }
    
    .time-box span {
        display: block;
        color: #f4b63a;
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1;
    }
    
    .time-box small {
        color: #000;
        font-size: 1rem;
        margin-top: 5px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    /* Mobile Responsive */
    
    @media (max-width: 768px) {
        .time-box {
            min-width: 90px;
            padding: 15px 20px;
        }
        .time-box span {
            font-size: 2.3rem;
        }
        .countdown-title {
            font-size: 1.5rem;
        }
    }
    /* Products */
    
  </style>
</head>

<body>
  <nav class="navbar navbar-dark px-3"><span class="navbar-brand">Lucky Feckers Competitions</span></nav>
  <div class="container py-5">
    <h2 class="text-center text-success mb-4 fw-bold">Limited Time Offer</h2>
    <div class="countdown mt-5 mb-5 text-center">


  <div id="timer" class="d-flex justify-content-center gap-4 flex-wrap">
    <div class="time-box">
      <span id="days">00</span>
      <small>Days</small>
    </div>
    <div class="time-box">
      <span id="hours">00</span>
      <small>Hours</small>
    </div>
    <div class="time-box">
      <span id="minutes">00</span>
      <small>Minutes</small>
    </div>
    <div class="time-box">
      <span id="seconds">00</span>
      <small>Seconds</small>
    </div>
  </div>
</div>

    <table class="table table-striped table-hover shadow text-center">
      <tr>
        <th>Name</th>
        <th>Entry ID</th>
      </tr>
      <?php
      $found = false;
      foreach ($entries as $e) {
        if ($e['status'] === 'Approved') {
          $found = true;
          echo "<tr><td>{$e['customer_name']}</td><td>{$e['entry_id']}</td></tr>";
        }
      }
      if (!$found)
        echo "<tr><td colspan='2' class='text-muted py-4'>No approved entries yet.</td></tr>";
      ?>
    </table>
  </div>
  <div class="text-center">
    <a href="index.php" class="btn btn-warning fw-bold rounded-3 px-4 py-2 mt-2">Back To Home</a>
  </div>
  <script>
// Countdown Timer Script
const targetDate = new Date("Dec 1, 2025 19:00:00").getTime(); // Set your target date

const countdown = setInterval(function() {
  const now = new Date().getTime();
  const distance = targetDate - now;

  if (distance <= 0) {
    clearInterval(countdown);
    document.getElementById("timer").innerHTML = "<h4 class='text-warning'>Entries Closed!</h4>";
    return;
  }

  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  document.getElementById("days").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds").textContent = seconds.toString().padStart(2, '0');
}, 1000);
document.addEventListener("DOMContentLoaded", function () {
  // Bootstrap modal instance
  var myModal = new bootstrap.Modal(document.getElementById('entryModal'), {});

  // Show popup every 10 seconds (10000 ms)
  setInterval(function () {
    myModal.show();
  }, 30000);
});
document.addEventListener("DOMContentLoaded", function () {
  var myModal = new bootstrap.Modal(document.getElementById('entryModal'), {});
  
  // Show only if not shown before in this session
  if (!sessionStorage.getItem("popupShown")) {
    setTimeout(function () {
      myModal.show();
      sessionStorage.setItem("popupShown", "true");
    }, 30000); // 40 seconds
  }
});
</script>
</body>

</html>