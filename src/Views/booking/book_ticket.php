
<link rel='stylesheet' type='text/css' href='../booking/css/book-ticket.css' />
<style>
/* Inline fixes for styles that might be missing or broken by path changes */
.form-container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
</style>

<div class="form-container">
    <form action="" method="POST">
        <div class="title">
            <div class="row">
                <div class="column">
                    <button type="button" class="chan" id="pd">1</button>
                    <p id="pdl">Passenger Details</p>
                </div>
                <div class="column">
                    <button type="button" class="chan" id="rj">2</button>
                    <p id="rjl">Review Journey</p>
                </div>
                <div class="column">
                    <button type="button" class="chan" id="pm">3</button>
                    <p id="pml">Payment</p>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <div class="column">
                    <label for="train_no">Train Number</label>
                    <input id="train_no" name="train_no" value="<?php echo htmlspecialchars($trainId); ?>" class="disable" readonly>
                </div>
                <div class="column">
                    <label for="train_name">Train Name</label>
                    <input id="train_name" name="train_name" value="<?php echo htmlspecialchars($trainName); ?>" class="disable" readonly>
                </div>
                <div class="column">
                    <label for="from_display">From Station</label>
                    <input id="from_display" value="<?php echo htmlspecialchars($fromStation['stop_code'] ?? ''); ?>" class="disable" readonly>
                    <!-- Hidden input for ID -->
                    <input type="hidden" name="from" value="<?php echo htmlspecialchars($fromStation['ord'] ?? ''); ?>"> 
                </div>
                <div class="column">
                    <label for="to_display">To Station</label>
                    <input id="to_display" value="<?php echo htmlspecialchars($toStation['stop_code'] ?? ''); ?>" class="disable" readonly>
                    <input type="hidden" name="to" value="<?php echo htmlspecialchars($toStation['ord'] ?? ''); ?>">
                </div>
                <div class="column">
                    <label for="class_display">Class</label>
                    <input id="class_display" value="<?php echo htmlspecialchars($classInfo['class_name'] ?? ''); ?>" class="disable" readonly>
                    <input type="hidden" name="class" value="<?php echo htmlspecialchars($classInfo['class_id'] ?? ''); ?>">
                </div>
            </div>

            <div class="row" style="margin-bottom: 15px;">
                <div class="column">
                    <label for="quota_display">Quota</label>
                    <input id="quota_display" value="<?php echo htmlspecialchars($quotaInfo['quota_name'] ?? ''); ?>" class="disable" readonly>
                    <input type="hidden" name="quota" value="<?php echo htmlspecialchars($quotaInfo['quota_id'] ?? ''); ?>">
                </div>
                <div class="column">
                    <label for="dept_time">Departure Time</label>
                    <input id="dept_time" name="dept_time" value="<?php echo htmlspecialchars(date('H:i A', strtotime($deptTime))); ?>" class="disable" readonly>
                </div>
                <div class="column">
                    <label for="arr_time">Arrival Time</label>
                    <input id="arr_time" name="arr_time" value="<?php echo htmlspecialchars(date('H:i A', strtotime($arrTime))); ?>" class="disable" readonly>
                </div>
                <div class="column">
                    <label for="date">Date of Booking</label>
                    <input id="date" name="date" value="<?php echo htmlspecialchars(date('d-m-Y', strtotime($date))); ?>" class="disable" readonly>
                </div>
            </div>

            <div id="note">•NOTE </div>
            <div id="note">• Fill the Full Name(No Intials).</div>
            <div id="note1">• Pasengers need to carry their original Govt. ID card.</div>

            <div class="row">
                <table id="passenger">
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Berth Preference</th>
                            <th style="width:100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="pdetails">
                            <td><input type="text" id="f_name" name="f_name[]" required></td>
                            <td><input type="text" id="l_name" name="l_name[]" required></td>
                            <td><input type="date" id="age" name="age[]" required></td>
                            <td style="width: 150px;">
                                <select name="gender[]" id="gender" class="form-select" required>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                    <option value="3">Transgender</option>
                                </select>
                            </td>
                            <td style="width: 210px;">
                                <select class="form-select" id="berth" name="berth[]" required>
                                    <option value="">--SELECT--</option>
                                    <?php foreach ($berths as $berth): ?>
                                        <option value="<?php echo $berth['id']; ?>">
                                            <?php echo $berth['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <button type="button" class="removeBtn"><i class="fa fa-xmark"></i> Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="row" style="margin-bottom: 25px; margin-top: 15px;">
                <div class="column" style="width: auto; margin-right: 10px;">
                    <button id="addPerson" class="addPerson"><i class="fa fa-plus"></i> Add Person/Add Infant with Berth</button>
                </div>
                <div class="column" style="width: auto;">
                    <button id="addPerson1" class="addPerson"><i class="fa fa-plus"></i> Add Infant without Berth</button>
                </div>
            </div>

            <div class="detail">
                <h1>Contact Details</h1>
                <label id="contact" for="phnum">Enter the Contact Number of the Passenger</label>
                <input type="number" id="phnum" class="form-select" name="phnum" maxlength="10" required>
            </div>

            <div class="fare">
                <table id="fare">
                    <!-- Submit button -->
                    <button style="float: right;" type="submit" id="submit" name="submit" class="form-btn">Next</button>
                    <a href="../index.php"><button type="button" style="float: right; margin-right: 10px;" class="form-btn">Cancel</button></a>
                    
                    <thead>
                        <tr id="price">
                            <th>Fare Summary</th>
                            <th>Price (in INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Ticket Fare</td>
                            <td>500</td> 
                        </tr>
                        <tr>
                            <td>Total Fare</td>
                            <td>500</td>
                        </tr>
                    </tbody>
                </table>
            </div>
             <!-- ReCaptcha Placeholder -->
             <!-- <div class="g-recaptcha" data-sitekey="..."></div> -->

        </div>
    </form>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
    $(document).ready(function () {
        $("#addPerson").click(function (e) {
            e.preventDefault();
            var count = $('.pdetails').length;
            if (count < 5) {
                // Construct the row HTML. Ideally this should be a template string or cloned from existing.
                // Reconstructing essential parts:
                var berthOptions = '<?php foreach($berths as $b) { echo "<option value=\"{$b['id']}\">{$b['name']}</option>"; } ?>';
                
                var html = '<tr class="pdetails">' + 
                    '<td><input type="text" name="f_name[]" required></td>' + 
                    '<td><input type="text" name="l_name[]" required></td>' + 
                    '<td><input type="date" name="age[]" required></td>' + 
                    '<td><select name="gender[]" class="form-select"><option value="1">Male</option><option value="2">Female</option><option value="3">Transgender</option></select></td>' + 
                    '<td><select class="form-select" name="berth[]"><option value="">--SELECT--</option>' + berthOptions + '</select></td>' + 
                    '<td><button type="button" class="removeBtn"><i class="fa fa-xmark"></i> Remove</button></td>' + 
                    '</tr>';
                $("#passenger tbody").append(html);
            } else {
                alert("Maximum 5 passengers allowed!");
            }
        });

        // Add Infant without berth (Same as above but maybe without berth option required? Legacy code duplicated it exactly.)
        $("#addPerson1").click(function (e) {
             e.preventDefault();
             $("#addPerson").click(); // Simplify to same behavior for now
        });

        $(document).on("click", ".removeBtn", function () {
            // Ensure at least one row remains? Legacy didn't check.
            if ($('.pdetails').length > 1) {
                $(this).closest('.pdetails').remove();
            } else {
                 alert("At least one passenger is required.");
            }
        });
        
        // Date restriction logic
        var dtToday = new Date();
        var maxDate = dtToday.toISOString().substring(0, 10);
        // This logic in legacy seems backwards for Age? 
        // Legacy: maxDate = year + '-' + month + '-' + day (Current Date).
        // Meaning DOB cannot be in future. Correct.
         $(document).on('focus', 'input[type="date"]', function() {
            $(this).attr('max', maxDate);
        });
    });
</script>
