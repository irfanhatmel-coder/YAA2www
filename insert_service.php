<?php
include "config/database.php";

mysqli_query($conn,"INSERT INTO service_jobs(

job_no,
quote_no,
description,
price,
periode,
status

) VALUES(

'$_POST[job_no]',
'$_POST[quote_no]',
'$_POST[description]',
'$_POST[price]',
'$_POST[periode]',
'$_POST[status]'

)");

header("Location:service.php");