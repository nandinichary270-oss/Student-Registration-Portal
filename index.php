
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-wrapper">

    <aside class="welcome-panel">
        <div class="brand">
            <span class="brand-icon">✦</span>
            STUDENT HUB
        </div>

        <div class="welcome-content">
            <span class="welcome-tag">YOUR FUTURE STARTS HERE</span>
            <h1>Dream Big.<br>Learn More.<br><span>Become More.</span></h1>
            <p>Take the first step towards your academic journey. Complete your registration and unlock new opportunities.</p>

            <div class="feature">
                <span>✧</span>
                <div>
                    <strong>Simple Registration</strong>
                    <small>Quick and easy application process</small>
                </div>
            </div>

            <div class="feature">
                <span>✧</span>
                <div>
                    <strong>Student Focused</strong>
                    <small>All your details in one place</small>
                </div>
            </div>

            <div class="feature">
                <span>✧</span>
                <div>
                    <strong>Start Your Journey</strong>
                    <small>Your next chapter begins today</small>
                </div>
            </div>
        </div>

        <div class="welcome-footer">
            <span>✦</span> Learn today. Lead tomorrow.
        </div>
    </aside>

    <main class="form-panel">

        <div class="form-heading">
            <span class="step-label">ADMISSION APPLICATION</span>
            <h2>Create Your Account</h2>
            <p>Please fill in your information carefully.</p>
        </div>

        <div class="progress-area">
            <div class="progress-text">
                <span>Registration details</span>
                <span id="progressPercent">0% completed</span>
            </div>
            <div class="progress-track">
                <div id="progressBar"></div>
            </div>
        </div>

        <form action="submit.php" method="POST" id="registrationForm">

            <section class="form-section">
                <h3><span class="section-number">01</span> Personal Information</h3>

                <div class="form-grid">
                    <div class="field">
                        <label>Full Name *</label>
                        <input type="text" name="student_name" placeholder="Enter your full name" required>
                    </div>

                    <div class="field">
                        <label>Date of Birth *</label>
                        <input type="date" name="dob" required>
                    </div>

                    <div class="field">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select gender</option>
                            <option>Female</option>
                            <option>Male</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="example@email.com" required>
                    </div>

                    <div class="field">
                        <label>Mobile Number *</label>
                        <input type="tel" name="phone" placeholder="10-digit mobile number" maxlength="10" required>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3><span class="section-number">02</span> Academic Information</h3>

                <div class="form-grid">
                    <div class="field">
                        <label>Course *</label>
                        <select name="course" required>
                            <option value="">Choose your course</option>
                            <option>B.E Computer Science</option>
                            <option>B.E Information Science</option>
                            <option>B.E Electronics</option>
                            <option>B.E Mechanical</option>
                            <option>BCA</option>
                            <option>BBA</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Current Semester *</label>
                        <select name="semester" required>
                            <option value="">Choose semester</option>
                            <option>1st Semester</option>
                            <option>2nd Semester</option>
                            <option>3rd Semester</option>
                            <option>4th Semester</option>
                            <option>5th Semester</option>
                            <option>6th Semester</option>
                            <option>7th Semester</option>
                            <option>8th Semester</option>
                        </select>
                    </div>

                    <div class="field full-width">
                        <label>College Name *</label>
                        <input type="text" name="college" placeholder="Enter your college name" required>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3><span class="section-number">03</span> Parent Information</h3>

                <div class="form-grid">
                    <div class="field">
                        <label>Parent / Guardian Name *</label>
                        <input type="text" name="father_name" placeholder="Enter parent name" required>
                    </div>

                    <div class="field">
                        <label>Parent Mobile Number *</label>
                        <input type="tel" name="parent_phone" placeholder="10-digit mobile number" maxlength="10" required>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3><span class="section-number">04</span> Address Information</h3>

                <div class="form-grid">
                    <div class="field full-width">
                        <label>Full Address *</label>
                        <textarea name="address" placeholder="House number, street and area" required></textarea>
                    </div>

                    <div class="field">
                        <label>City *</label>
                        <input type="text" name="city" placeholder="Enter city" required>
                    </div>

                    <div class="field">
                        <label>State *</label>
                        <input type="text" name="state" placeholder="Enter state" required>
                    </div>

                    <div class="field">
                        <label>PIN Code *</label>
                        <input type="text" name="pincode" placeholder="6-digit PIN code" maxlength="6" required>
                    </div>
                </div>
            </section>

            <label class="terms">
                <input type="checkbox" name="terms" required>
                <span>I confirm that the information provided is correct.</span>
            </label>

            <button type="submit" class="submit-btn">
                Submit Application <span>→</span>
            </button>

            <p class="form-note">✦ Please review your details before submitting.</p>

        </form>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
