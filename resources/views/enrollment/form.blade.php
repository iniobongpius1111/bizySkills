@csrf
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enrollment Form</title>
<style>body{font-family:Arial;background:#0A0A0F;color:#fff;display:flex;justify-content:center;align-items:center;min-height:100vh}.container{width:90%;max-width:600px;background:#1A1A24;padding:30px;border-radius:12px}input,select,button{width:100%;padding:12px;margin:10px 0}button{background:#C9A84C;border:none;font-weight:bold}</style>
</head><body><div class="container"><h2>Student Enrollment Form</h2>
<form method="POST" action="{{ route('enrollment.store') }}"  action="{{ route('enrollment.success') }}" method="GET">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="tel" name="contact" placeholder="Contact Number" required>
<input type="tel" name="whatsapp" placeholder="WhatsApp Number" required>
<select name="course" required>
<option value="">Choose Course</option>
<option>Digital Marketing Full Stack - ₦180,000</option>
<option>Web Development Full Stack - ₦200,000</option>
<option>Project Management Full Stack - ₦200,000</option>
<option>CRM & Automation - ₦450,000</option>
<option>Video Creation & Production - ₦300,000</option>
<option>Content Management Full Stack - ₦300,000</option>
</select>
<button type="submit">Submit Enrollment</button>
</form></div></body></html>