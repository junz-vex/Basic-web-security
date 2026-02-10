// password-reset.js - Fixed inline error messages
let currentStep = 1;
let savedUsername = "";
let otpTimer;
let resendTimer;

/* --- Utility: Show Message --- */
function showMessage(message, type = 'error', formId = null) {
  // Find the form to insert message into
  const form = formId ? document.getElementById(formId) : document.querySelector('form.active');
  if (!form) return;
  
  // Remove any existing messages in this form
  const existingMsg = form.querySelector('.message');
  if (existingMsg) {
    existingMsg.remove();
  }
  
  // Create message element
  const msgDiv = document.createElement('div');
  msgDiv.className = `message ${type}`;
  msgDiv.textContent = message;
  msgDiv.style.opacity = '0';
  
  // Insert at the top of the form
  form.insertBefore(msgDiv, form.firstChild);
  
  // Fade in
  setTimeout(() => {
    msgDiv.style.opacity = '1';
  }, 10);
  
  // Auto-remove after 5 seconds (only for success messages)
  if (type === 'success') {
    setTimeout(() => {
      msgDiv.style.opacity = '0';
      setTimeout(() => msgDiv.remove(), 300);
    }, 5000);
  }
}

/* --- Step Navigation --- */
function showStep(step) {
  document.querySelectorAll("form").forEach(f => f.classList.remove("active"));
  document.querySelectorAll(".step").forEach(s => s.classList.remove("active"));

  document.getElementById("step" + step).classList.add("active");
  document.getElementById("s" + step).classList.add("active");
  currentStep = step;
}

/* --- STEP 1: CHECK USER --- */
document.getElementById("step1").addEventListener("submit", async (e) => {
  e.preventDefault();
  savedUsername = document.getElementById("username").value.trim();

  if (!savedUsername) {
    showMessage("Please enter your username", 'error', 'step1');
    return;
  }

  const btn = e.target.querySelector('button');
  btn.disabled = true;
  btn.textContent = 'Checking...';

  try {
    const res = await fetch("../php/check_user.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: `username=${encodeURIComponent(savedUsername)}`
    });

    const text = await res.text();
    console.log("Check User Response:", text);
    
    const data = JSON.parse(text);
    if (data.success) {
      await sendOTP();
      showStep(2);
    } else {
      showMessage(data.message || "User not found", 'error', 'step1');
    }
  } catch (err) {
    console.error("Error:", err);
    showMessage("Server error. Please try again later.", 'error', 'step1');
  } finally {
    btn.disabled = false;
    btn.textContent = 'Next';
  }
});

/* --- STEP 2: SEND OTP --- */
async function sendOTP() {
    console.log("=== sendOTP() called ===");
    console.log("Username:", savedUsername);
    
    try {
      const res = await fetch("../php/send_otp.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `username=${encodeURIComponent(savedUsername)}`
      });
      
      const text = await res.text();
      console.log("Raw response:", text);
      
      let data;
      try {
        data = JSON.parse(text);
        console.log("Parsed data:", data);
      } catch (parseError) {
        console.error("Failed to parse JSON:", parseError);
        console.log("Raw text was:", text);
        showMessage("Server returned invalid response.", 'error', 'step2');
        return;
      }
      
      if (data.success) {
        showMessage(data.message, 'success', 'step2');
        // Start timers
        startOTPTimer(120);
        startResendTimer(60);
        
        // Show debug info if available
        if (data.debug) {
          console.log("Debug info:", data.debug);
          // For testing only - show OTP in console
          if (data.debug.otp_stored) {
            console.log("📧 TESTING - Generated OTP:", data.debug.otp_stored);
          }
        }
      } else {
        showMessage(data.message || "Failed to send OTP", 'error', 'step2');
      }
    } catch (err) {
      console.error("Network/Request Error:", err);
      showMessage("Failed to send OTP. Please try again.", 'error', 'step2');
    }
  }

/* --- STEP 2: VERIFY OTP --- */
document.getElementById("step2").addEventListener("submit", async (e) => {
  e.preventDefault();
  const otp = document.getElementById("otp").value.trim();
  
  if (!otp) {
    showMessage("Please enter the OTP", 'error', 'step2');
    return;
  }
  
  if (otp.length !== 6) {
    showMessage("OTP must be 6 digits", 'error', 'step2');
    return;
  }

  const btn = e.target.querySelector('button');
  btn.disabled = true;
  btn.textContent = 'Verifying...';

  try {
    const res = await fetch("../php/verify_otp.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: `username=${encodeURIComponent(savedUsername)}&otp=${encodeURIComponent(otp)}`
    });
    
    const text = await res.text();
    console.log("Verify OTP Response:", text);
    
    const data = JSON.parse(text);
    if (data.success) {
      clearInterval(otpTimer);
      clearInterval(resendTimer);
      showMessage("OTP verified successfully!", 'success', 'step2');
      setTimeout(() => {
        loadQuestions();
        showStep(3);
      }, 1000);
    } else {
      showMessage(data.message || "Invalid OTP. Please try again.", 'error', 'step2');
    }
  } catch (err) {
    console.error("Verify Error:", err);
    showMessage("Verification failed. Please try again.", 'error', 'step2');
  } finally {
    btn.disabled = false;
    btn.textContent = 'Verify OTP';
  }
});

/* --- STEP 3: LOAD QUESTIONS --- */
async function loadQuestions() {
  try {
    const res = await fetch("../php/get_questions.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: `username=${encodeURIComponent(savedUsername)}`
    });
    
    const text = await res.text();
    console.log("Questions Response:", text);
    
    const data = JSON.parse(text);

    const select = document.getElementById("question");
    select.innerHTML = `<option value="">-- Select question --</option>`;

    if (data.success) {
      data.questions.forEach(q => {
        select.innerHTML += `<option value="${q.id}">${q.text}</option>`;
      });
    } else {
      showMessage(data.message || "Failed to load questions", 'error', 'step3');
    }
  } catch (err) {
    console.error("Load Questions Error:", err);
    showMessage("Failed to load questions. Please try again.", 'error', 'step3');
  }
}

/* --- STEP 3: VERIFY ANSWER --- */
document.getElementById("step3").addEventListener("submit", async (e) => {
  e.preventDefault();

  const qid = document.getElementById("question").value;
  const ans = document.getElementById("answer").value.trim();

  if (!qid) {
    showMessage("Please select a security question", 'error', 'step3');
    return;
  }
  
  if (!ans) {
    showMessage("Please enter your answer", 'error', 'step3');
    return;
  }

  const btn = e.target.querySelector('button');
  btn.disabled = true;
  btn.textContent = 'Verifying...';

  try {
    const res = await fetch("../php/verify_answer.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: `username=${encodeURIComponent(savedUsername)}&qid=${qid}&answer=${encodeURIComponent(ans)}`
    });
    
    const text = await res.text();
    console.log("Verify Answer Response:", text);
    
    const data = JSON.parse(text);

    if (data.success) {
      showMessage("Answer verified successfully!", 'success', 'step3');
      setTimeout(() => {
        document.getElementById("finalUsername").value = savedUsername;
        showStep(4);
      }, 1000);
    } else {
      showMessage(data.message || "Incorrect answer. Please try again.", 'error', 'step3');
    }
  } catch (err) {
    console.error("Verify Answer Error:", err);
    showMessage("Verification failed. Please try again.", 'error', 'step3');
  } finally {
    btn.disabled = false;
    btn.textContent = 'Verify Answer';
  }
});

/* --- STEP 4: RESET PASSWORD --- */
document.getElementById("step4").addEventListener("submit", async (e) => {
  e.preventDefault();

  const pass = e.target.new_password.value.trim();
  const confirm = e.target.confirm_password.value.trim();

  if (!pass || !confirm) {
    showMessage("Please enter both password fields", 'error', 'step4');
    return;
  }
  
  if (pass !== confirm) {
    showMessage("Passwords do not match", 'error', 'step4');
    return;
  }
  
  if (pass.length < 6) {
    showMessage("Password must be at least 6 characters", 'error', 'step4');
    return;
  }

  const btn = e.target.querySelector('button');
  btn.disabled = true;
  btn.textContent = 'Resetting...';

  try {
    const res = await fetch("../php/reset-password.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: `username=${encodeURIComponent(savedUsername)}&new_password=${encodeURIComponent(pass)}`
    });
    
    const text = await res.text();
    console.log("Reset Password Response:", text);
    
    const data = JSON.parse(text);

    if (data.success) {
      showMessage(data.message || "Password reset successful! Redirecting...", 'success', 'step4');
      setTimeout(() => {
        window.location.href = "../html/login.html";
      }, 2000);
    } else {
      showMessage(data.message || "Failed to reset password", 'error', 'step4');
    }
  } catch (err) {
    console.error("Reset Password Error:", err);
    showMessage("Password reset failed. Please try again.", 'error', 'step4');
  } finally {
    btn.disabled = false;
    btn.textContent = 'Reset Password';
  }
});

/* --- RESEND OTP --- */
function resendOTP() {
  const link = document.getElementById('resend-link');
  if (link && link.classList.contains('disabled')) {
    return;
  }
  
  sendOTP();
  startResendTimer(60);
}

/* --- OTP TIMER (2 minutes) --- */
function startOTPTimer(seconds) {
  let timeLeft = seconds;
  const display = document.getElementById('otp-timer');
  if (!display) return;
  
  clearInterval(otpTimer);
  
  otpTimer = setInterval(() => {
    const mins = Math.floor(timeLeft / 60);
    const secs = timeLeft % 60;
    
    display.textContent = `OTP expires in: ${mins}:${secs.toString().padStart(2, '0')}`;
    display.style.color = '#667eea';
    
    if (timeLeft <= 0) {
      clearInterval(otpTimer);
      display.textContent = 'OTP expired. Please request a new one.';
      display.style.color = '#f44336';
    }
    
    timeLeft--;
  }, 1000);
}

/* --- RESEND TIMER (60 seconds cooldown) --- */
function startResendTimer(seconds) {
  let timeLeft = seconds;
  const link = document.getElementById('resend-link');
  const timer = document.getElementById('resend-timer');
  const countdown = document.getElementById('countdown');
  
  if (!link || !timer || !countdown) return;
  
  link.classList.add('disabled');
  timer.style.display = 'block';
  
  clearInterval(resendTimer);
  
  resendTimer = setInterval(() => {
    countdown.textContent = timeLeft;
    
    if (timeLeft <= 0) {
      clearInterval(resendTimer);
      link.classList.remove('disabled');
      timer.style.display = 'none';
    }
    
    timeLeft--;
  }, 1000);
}