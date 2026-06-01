<?php
include "../includes/functions.php";
$id = $_GET['id'];
$sql = "SELECT maintenance_requests.* ,departments.name as department_name,
drivers.name as driver_name,maintenance_type.name as maintenance_type,vehicles.vehicle_num ,
maintenance_status.name as status ,
(select group_concat(description) from maintenance_request_descriptions where maintenance_request_id=maintenance_requests.id) as description_list,
(SELECT note 
    FROM maintenance_requests AS mr2
    WHERE mr2.vehicle_id = maintenance_requests.vehicle_id 
    AND mr2.id < maintenance_requests.id 
    ORDER BY mr2.id DESC 
    LIMIT 1) AS previous_note,

        
        (SELECT note 
        FROM maintenance_status_history 
        WHERE maintenance_request_id = maintenance_requests.id 
        ORDER BY id DESC 
        LIMIT 1)  as status_note
from maintenance_requests 
inner join departments on maintenance_requests.department_id = departments.id
left join drivers on maintenance_requests.driver_id = drivers.id
inner join maintenance_type on maintenance_requests.type = maintenance_type.id
inner join vehicles on maintenance_requests.vehicle_id = vehicles.id
inner join maintenance_status on maintenance_requests.status_id = maintenance_status.id

WHERE maintenance_requests.id='$id'
order by maintenance_requests.id ASC";
// echo $sql;
// die;
$row = get_record($sql);



require_once('tcpdf_include.php');

// create new PDF document

$pdf = new TCPDF(PDF_PAGE_ORIENTATION_LAND, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);


// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set some language dependent data:
$lg = array();
$lg['a_meta_charset'] = 'UTF-8';
$lg['a_meta_dir'] = 'rtl';
$lg['a_meta_language'] = 'fa';
$lg['w_page'] = 'page';

// set some language-dependent strings (optional)
$pdf->setLanguageArray($lg);
// set LTR direction for english translation
$pdf->setRTL(true);
// print newline
$pdf->Ln();
$pdf->SetFont('freeserif', '', 10);

// add a page
$pdf->AddPage();

$htmlcontent = '<h3 style="text-align:center"><img width="150" src="' . IMAGES . header . '"></h3>';
$htmlcontent .= '<h3 style="text-align:center">' . company_Name . ' </h3>';
$htmlcontent .= '<h5 style="text-align:center">  طلب   للصيانة  </h5> <br><br><br><br> ';

$htmlcontent .= '<table cellpadding="5" border="1">
<tr>
<th width="8%">#</th>

<th>الرقم التسلسلي</th>
<th> القسم</th>
<th> السائق</th>
<th>التاريخ والساعة</th>
<th>نوع الصيانة</th>
<th>رقم المركبة</th>
<th>رقم العداد</th>
<th>حالة الصيانة</th>
<th>ملاحظة الحالة</th>
<th>الملاحظة السابقة</th>

</tr> ';

$htmlcontent .= '<tr>
                <td>1</td>
                <td>' . $row['maintenance_number'] . '</td>
                
                <td>' . $row['department_name'] . '</td>
                <td>' . $row['driver_name'] . '</td>
                <td>' . $row['created_at'] . '</td>
                <td>' . $row['maintenance_type'] . '</td>
                <td>' . $row['vehicle_num'] . '</td>
                <td>' . $row['counter_number'] . '</td>
                <td>' . $row['status'] . '</td>
                <td>' . $row['status_note'] . '</td>
                <td>' . $row['previous_note'] . '</td>

            </tr>';

$htmlcontent .= '</table>';
$htmlcontent .= '<h3></h3>';

$htmlcontent .= '<table cellpadding="5" border="1">
<tr>
<th width="8%">#</th>
<th>وصف العملية</th>
<th> الفني المسؤول</th>
</tr>';

$i = 1;
$total = 0;

// Execute the query before entering the loop
$row2 = mysqli_query($conn, "SELECT
maintenance_request_descriptions.*,users.name as technicianName
FROM
maintenance_request_descriptions
left join users on maintenance_request_descriptions.technician = users.id
WHERE
maintenance_request_id = '$id'
");


while ($value = mysqli_fetch_array($row2)) {
    // Query to fetch all users with role_id 3
    $usersWithRole3 = get_SpecificList("users", "role_id", 3); // Assume this function returns an array of users with role_id 3
            
    $htmlcontent .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . $value['description'] . '</td>
                <td>';
                if (!empty($value['technicianName'])) {
                        // Display each user's full name
                        $htmlcontent .= htmlspecialchars($value['technicianName']); // Use htmlspecialchars to avoid XSS
                   
                }

                
                else if (!empty($usersWithRole3)) {
                    $htmlcontent .= '<ul>';
                    foreach ($usersWithRole3 as $user) {
                        // Display each user's full name
                        $htmlcontent .= '<li>' . htmlspecialchars($user->name) . '</li>'; // Use htmlspecialchars to avoid XSS
                    }
                    $htmlcontent .= '</ul>';
                }
            
                $htmlcontent .= ' </td>
                        </tr>';
}

$htmlcontent .= '</table>';
$htmlcontent .= '<h3></h3>';

    $htmlcontent .= '<table cellpadding="5" border="1">
<tr>
<th width="8%">#</th>
<th>التاريخ والساعة</th>

<th>الاعمال المنجزة</th>
<th>القطع</th>
<th>المستودع</th>
<th> الملاحظات والنتائج</th>
</tr>';

    $x = 1;
    $total = 0;

    // Execute the query before entering the loop
    $row3 = mysqli_query($conn, "SELECT
 maintenance_end.*
 from maintenance_end 
 where maintenance_end.maintenance_request_id='$id'
 order by maintenance_end.id DESC;");


    while ($value2 = mysqli_fetch_array($row3)) {

        $htmlcontent .= '<tr>
                <td>' . $x++ . '</td>
                <td>' . $value2['created_at'] . '</td>
                <td>' . $value2['completed_tasks'] . '</td>
                <td>' . $value2['parts'] . '</td>
                <td>' . $value2['warehouse'] . '</td>
                <td>' . $value2['note'] . '</td>
              

                </tr>';
    }
    $htmlcontent .= '</table>';

$sql = "SELECT inspections.* ,
(SELECT group_concat(checklist_id) from inspection_checklist where status='valid') as validparts,
(SELECT group_concat(checklist_id) from inspection_checklist where status='invalid') as invalidparts

from inspections  
inner join inspection_checklist on inspections.id = inspection_checklist.inspection_id
where inspections.maintenance_request_id='" . $id . "'";
// echo $sql.'<br>';

$info = get_record($sql);
$invalid = explode(",", $info['invalidparts']);
$valid = explode(",", $info['validparts']);
$row5 =get_checklistByVehicleInspection($info['inspection_type'],$info['machinery_type']);
// echo $sql;

    foreach ($row5 as $value3) {
        $htmlcontent .= '<h3></h3>';
    
        $htmlcontent .= '<table border="1" cellpadding="5">';
        $htmlcontent .= '<tr nobr="true"><td><h5>' . $value3->name . '</h5> 
       </td>
       <td align="center"> الفحص </td>
       </tr>';
        $list = get_SpecificList2('checklist','checklist_category_id',$value3->id,'car_type_id',$info['machinery_type']);
    
        foreach ($list as $key => $listvalue) {
            $checkvalid=$checkinvalid='false';
    
            if (in_array($listvalue->id ,$invalid )){
                $checkinvalid='true';
            }
            if (in_array($listvalue->id ,$valid )){
                $checkvalid='true';
            }
            // echo $checkvalid.'<br>';
            $htmlcontent .='<tr nobr="true"><td>'.$listvalue->name.'</td> ';
            $htmlcontent .='<td align="center">
                <input checked="'.$checkinvalid.'" type="radio" readonly="true" 
            name="radioquestion'.$listvalue->id.'" id="rqa'.$listvalue->id.'" value="1" /><label for="rqa'.$listvalue->id.'">غير سليم</label>
        
            <input checked="'.$checkvalid.'" type="radio" name="radioquestion1'.$listvalue->id.'" readonly="true" id="valid'.$listvalue->id.'" value="2"/>
            <label for="valid'.$listvalue->id.'">سليم</label> </td>';
            $htmlcontent .=' </tr>';
        }
        $htmlcontent .= '</table>';
    }


$htmlcontent .= " <p> النتيجة والملاحظات : " . $info['note'] . '</p>';


$pdf->WriteHTML($htmlcontent, true, 0, true, 0);


ob_end_clean();
//Close and output PDF document
$pdf->Output('maintenance.pdf', 'I');
