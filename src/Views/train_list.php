<div class="form-container">
    <form action="" method="GET">
        <div class="form-group">
            <div class="row">
                <div class="column">
                    <label id="showtrain" for="from">Source</label>
                    <select class="form-select" id="from" name="from">
                        <?php foreach ($stops as $stop): ?>
                            <option value="<?php echo $stop['ord']; ?>" <?php echo (isset($searchParams['from']) && $searchParams['from'] == $stop['ord']) ? 'selected' : ''; ?>>
                                <?php echo $stop['stop_code']; ?> - <?php echo $stop['stop_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="column">
                    <label id="showtrain" for="to">Destination</label>
                    <select class="form-select" id="to" name="to">
                        <?php foreach ($stops as $stop): ?>
                            <option value="<?php echo $stop['ord']; ?>" <?php echo (isset($searchParams['to']) && $searchParams['to'] == $stop['ord']) ? 'selected' : ''; ?>>
                                <?php echo $stop['stop_code']; ?> - <?php echo $stop['stop_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="column">
                    <label id="showtrain" for="date">Date</label>
                    <input type="date" id="date" name="date" value="<?php echo $searchParams['date'] ?? date('Y-m-d'); ?>" />
                </div>
                <div class="column">
                    <label id="showtrain" for="class">Class</label>
                    <select class="form-select" id="class" name="class">
                        <?php foreach ($classes as $cls): ?>
                            <option value="<?php echo $cls['class_id']; ?>" <?php echo (isset($searchParams['class']) && $searchParams['class'] == $cls['class_id']) ? 'selected' : ''; ?>>
                                <?php echo $cls['class_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="column">
                    <label id="showtrain" for="quota">Quota</label>
                    <select class="form-select" id="quota" name="quota">
                        <?php foreach ($quotas as $quota): ?>
                            <option value="<?php echo $quota['quota_id']; ?>" <?php echo (isset($searchParams['quota']) && $searchParams['quota'] == $quota['quota_id']) ? 'selected' : ''; ?>>
                                <?php echo $quota['quota_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="column">
                    <button type="submit" name="submit" class="searchBtn"><i class="fa fa-search"></i><b>Search</b></button>
                </div>
            </div>

            <?php if (!empty($errorMsg)): ?>
                <div class="row">
                    <p style="color: red;"><b><?php echo $errorMsg; ?></b></p>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['from'])): ?>
                <div class="row" style="overflow-x: scroll;">
                    <table style="margin-top: 20px;" id="table-id" class="table">
                        <thead>
                            <tr>
                                <th>Sl. No.</th>
                                <th>Train Number</th>
                                <th>Train Name</th>
                                <th>Departure Time</th>
                                <th>Arrival Time</th>
                                <th>Duration</th>
                                <th>Distance</th>
                                <th>Runs On</th>
                                <th>Accessibility</th>
                                <th>Book</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($trainResults) > 0): ?>
                                <?php $sl = 1; foreach ($trainResults as $row): ?>
                                    <tr>
                                        <td><?php echo $sl++; ?></td>
                                        <td><?php echo $row['train_num']; ?></td>
                                        <td><?php echo $row['train_name']; ?></td>
                                        <td><?php echo date('H:i A', strtotime($row['arr_time'])); ?></td>
                                        <td><?php echo date('H:i A', strtotime($row['dept_time'])); ?></td>
                                        <td><?php echo $row['duration']; ?></td>
                                        <td><?php echo $row['distance'] . ' KM'; ?></td>
                                        <td><?php echo $row['days']; ?></td>
                                        <td>
                                            <select class="available" id="available" required>
                                                <option value="" disabled selected hidden>Check</option>
                                                <option value="1">SL-0068</option>
                                                <option value="2">AC(3)-023</option>
                                            </select>
                                        </td>
                                        <td>
                                            <a href="./bookTicket.php?train_id=<?php echo $row['train_num']; ?>&train_name=<?php echo $row['train_name']; ?>&arr_time=<?php echo $row['arr_time']; ?>&dept_time=<?php echo $row['dept_time']; ?>&date=<?php echo date('Y-m-d'); ?>&from=<?php echo $row['schedule_from']; ?>&to=<?php echo $row['schedule_to']; ?>&class=<?php echo $row['class_id']; ?>&quota=<?php echo $row['quota_id']; ?>">Book</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10"><center>NO RECORD FOUND !!</center></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Inline styles for this specific page if needed, or link to css -->
<link rel='stylesheet' type='text/css' href='/or2s/User/booking/css/train-list.css' />
