<!DOCTYPE html>
<html>
<head>

<title>Emergency Alerts</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center">Emergency Alerts</h2>

<div class="alert alert-danger mt-4">

<h5>Flood Warning</h5>

Water level rising in Rampura village.  
Move to nearest shelter immediately.

</div>

<div class="alert alert-warning">

<h5>Heavy Rain Alert</h5>

Heavy rainfall expected in next 6 hours.

</div>

<div class="alert alert-info">

<h5>Food Distribution Update</h5>

Food packets available at Panchayat Hall from 3 PM.

</div>

</div>
<h2>Emergency Alerts</h2>

<p>Important announcements will appear here.</p>

<button onclick="speakAlert()">Play Emergency Alert</button>
<script>

function speakAlert(){

var message = "{{ session('alert_message') }}";

var speech = new SpeechSynthesisUtterance(message);

speech.lang="en-IN";

window.speechSynthesis.speak(speech);
}

</script>
@if(isset($sms_message))

<div style="background:green;color:white;padding:20px;margin-top:20px;">

<h3>SMS Sent To Rural Users</h3>

<pre>{{ $sms_message }}</pre>

</div>

@endif

</body>
</html>