
<link rel='stylesheet' type='text/css' href='../booking/css/booking.css' /> <!-- Reusing booking css -->
<style>
/* Inline fixes */
.form-container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
</style>

<div class="form-container">
    <div class="title">
        <div class="row">
            <div class="column">
                <button class="chan" id="pd"><a href="#">1</a></button>
                <p id="pdl">Passenger Details</p>
            </div>
            <div class="column">
                <button type="button" class="chan" id="rj">2</button>
                <p id="rjl">Review Journey</p>
            </div>
            <div class="column">
                <button class="chan" id="pm"><a href="../payment/creditCard.php">3</a></button> <!-- Adjust link as needed -->
                <p id="pml">Payment</p>
            </div>
        </div>          
    </div>

    <div class="form-group">
        <div class="row">
            <div class="column">
                <label>Train Number</label>
                <input value="<?php echo htmlspecialchars($booking['train_no'] ?? ''); ?>" class="disable" readonly>
            </div>
            <div class="column">
                <label>Train Name</label>
                <input value="<?php echo htmlspecialchars($booking['train_name'] ?? ''); ?>" class="disable" readonly>
            </div>
            <div class="column">
                <label>Source</label>
                <input value="<?php echo htmlspecialchars($booking['source'] ?? ''); // Maps to ID currently, ideally fetch name ?>" class="disable" readonly>
            </div>
            <div class="column">
                <label>Destination</label>
                <input value="<?php echo htmlspecialchars($booking['dest'] ?? ''); ?>" class="disable" readonly>
            </div>
            <div class="column">
                <label>Class</label>
                <input value="<?php echo htmlspecialchars($booking['class'] ?? ''); ?>" class="disable" readonly>
            </div>
        </div>

        <div class="row" style="border-top: 3px solid #000; margin-top: 20px; padding-top: 10px;">
            <div id="note">•NOTE</div>
            <div id="note">• Review the details.</div>
            <div id="note1">• Click on the next button to move to the Payment Gateway.</div>
            
            <?php if(isset($passengers) && count($passengers) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Berth Preference</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach($passengers as $row): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['f_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['l_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['age']); // Date format? ?></td>
                        <td>
                            <?php 
                                if($row['gender'] == 1) echo 'Male';
                                elseif($row['gender'] == 2) echo 'Female';
                                else echo 'Transgender';
                            ?>
                        </td>
                        <td>
                            <?php
                                // Map berth IDs to Names (Simplified)
                                $b = $row['berth'];
                                if($b == 1) echo 'Lower Berth';
                                elseif($b == 2) echo 'Middle Berth';
                                elseif($b == 3) echo 'Upper Berth';
                                elseif($b == 4) echo 'Side Lower';
                                elseif($b == 5) echo 'Side Upper';
                                else echo $b;
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <div style="margin-top: 20px; text-align: right;">
             <!-- Link to Payment - For now sticking to legacy static link -->
             <a href="/or2s/User/payment/creditCard.php" class="form-btn" style="text-decoration:none; color:white; padding: 10px 20px; background: #000;">Next</a>
        </div>
    </div>
</div>
