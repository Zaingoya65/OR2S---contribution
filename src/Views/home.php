<main>
    <section class="banner homeImage">
        <i class="fas fa-language" id="language" style="color: white; position: absolute; margin-left: 9px; margin-top: 6px;"></i>
        <div id="google_translate_element" style="margin-left: 34px; padding: 1px;"></div>

        <div class="form-container">
            <form action="./booking/train-list.php" method="GET">
                <h3>
                    <a target="_blank" rel="noopener" href="https://amritmahotsav.nic.in/">
                        <img id="azadi" src="./images/azadi.png" width="90px">
                    </a>
                    <b> Find Train </b>
                </h3>
                
                <div id="tnd">
                    <b>
                        <?php
                        date_default_timezone_set('Asia/Kolkata');
                        echo date('d-m-Y' . " " . 'l' . " " . 'h:i:s A');
                        ?>
                    </b>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="column">
                            <label for="from">Source Station</label>
                            <select class="form-select select1" id="from" name="from" required>
                                <option value="" disabled selected></option>
                                <?php foreach ($stops as $stop): ?>
                                    <option value="<?php echo $stop['ord']; ?>">
                                        <?php echo $stop['stop_code']; ?> - <?php echo $stop['stop_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="column">
                            <label for="to">Destination Station</label>
                            <select class="form-select select2" id="to" name="to" required>
                                <option value="" disabled selected></option>
                                <?php foreach ($stops as $stop): ?>
                                    <option value="<?php echo $stop['ord']; ?>">
                                        <?php echo $stop['stop_code']; ?> - <?php echo $stop['stop_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="column" style="width: 50%;">
                            <label for="date">Date</label>
                            <input type="date" value="<?php echo date('Y-m-d'); ?>" id="inputdate" name="inputdate" required>
                        </div>
                        <div class="column" style="width: 50%;">
                            <label for="class">Class</label>
                            <select class="form-select" id="class" name="class" required>
                                <option value="" disabled selected></option>
                                <?php foreach ($classes as $cls): ?>
                                    <option value="<?php echo $cls['class_id']; ?>">
                                        <?php echo $cls['class_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="column" style="width: 50%;">
                            <label for="quota">Quota</label>
                            <select class="form-select" id="quota" name="quota" required>
                                <option value="" disabled selected></option>
                                <?php foreach ($quotas as $quota): ?>
                                    <option value="<?php echo $quota['quota_id']; ?>">
                                        <?php echo $quota['quota_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <button style="width: 20%;" type="reset" id="resetBtn" name="reset">
                    <i class="fa fa-rotate-right"></i> Reset
                </button>
                <button style="width: 70%;" type="submit" id="searchBtn" name="submit" class="form-btn">
                    <i class="fa fa-search"></i> Check Availability
                </button>
            </form>
        </div>
    </section>
</main>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script type="text/javascript">
    $(function () {
        var dtToday = new Date();
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        if (month < 10) month = '0' + month.toString();
        if (day < 10) day = '0' + day.toString();
        var maxDate = year + '-' + month + '-' + day;
        $('#inputdate').attr('min', maxDate);
    });
</script>
