<?php require('Common/Header.php') ?>
<?php
if (isset($_POST['generate_report'])) {
    $year = realEscape('year');
    if (isset($_POST['month'])) {
        $month = $_POST['month'];
    } else {
        $month = '';
    }

    if ($month != '' && $year != '') {
        $_SESSION['order_report_year'] = $year;
        $_SESSION['order_report_month'] = $month;
       redirect('generate_order_report.php');
    }
}
?>

<div class="container-fluid">

    

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Order Report</h6>

                </div>

                <div class="card-body">

                    <form method="POST">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Year</label>
                                <select name="year" class="form-control selectpicker border" data-live-search='true'>

                                    <?php
                                    $get_unique_year = mysqli_query($conn, "SELECT DISTINCT year FROM `orders_status` ");
                                    while ($f = mysqli_fetch_assoc($get_unique_year)) {
                                        echo "<option value='$f[year]'>$f[year]</option>";
                                    }
                                    ?>

                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label label-color font-weight-bold">Months</label>

                                <div class="list-group">
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="January">
                                        January
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="February">
                                        February
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="March">
                                        March
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="April">
                                        April
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="May">
                                        May
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="June">
                                        June
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="July">
                                        July
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="August">
                                        August
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="September">
                                        September
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="October">
                                        October
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="November">
                                        November
                                    </label>
                                    <label class="list-group-item pt-2 pb-2 border" style="padding-left: 30px;">
                                        <input class="form-check-input me-1" name='month[]' type="checkbox" value="December">
                                        December
                                    </label>
                                </div>

                            </div>
                            <div class="col-12">
                                <button type="submit" name="generate_report" class="btn btn-primary">Generate</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

<?php require('Common/Footer.php') ?>

</body>

</html>