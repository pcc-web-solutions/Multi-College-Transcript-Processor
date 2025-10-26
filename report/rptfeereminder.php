<?php
session_start();
require_once '../inc/session.php';
if( $_SESSION['user']['roll'] != 'accounts_clerk' ){
	echo "<h5>You do not have permission to access this report. Kindly login first</h5>";
	exit();
}

if(!isset($_SESSION['students'])){
	echo "<h5>Could not load student information</h5>";
	exit();
}
else{
	function getAttendedSessions($session_admitted, $curr_session){
		global $conn, $term, $year;
		$attended_sessions = array();

		$sql = "SELECT session.term_no AS number FROM session WHERE session.term_name = '$term' AND session.year = '$year'";
		$result = $conn->readData_array($sql);
		$from = $result[0]['number'];

		$sql = "SELECT session.term_no AS number FROM session WHERE session.term_name = '$term' AND session.year = '$year'";
		$result = $conn->readData_array($sql);
		$to = $result[0]['number'];

		if(($to - $from) >= 1){
			for ($i=$from; $i<$to; $i++) { 
				$sql = "SELECT id, term, year, opening, closing FROM session WHERE session.number = '$i' ";
				$result = $conn->readData_array($sql);
				$attended_sessions[] = array("id"=>$result[0]['id'],"term"=>$result[0]['term'],"year"=>$result[0]['year'],"opening"=>$result[0]['opening'],"closing"=>$result[0]['closing']);
			}
			$response = array("status"=>"success", "attended_sessions"=>$attended_sessions);
		}else{
			$response = array("status"=>"error", "message"=>"No previous session attended");
		}
		
		return $response;
	}

	function processPreviousArrears($session, $admno){
		global $conn; $response = array();
		$sql = "SELECT votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm WHERE payment.session = '$session' AND votehead_fee.session = '$session' AND votehead_fee.program = student.program AND student.adm = '$admno' GROUP BY student.adm, votehead.vh_name ORDER BY votehead.vh_name ASC";
		$numrows = $conn->numRows($sql);
		if ($numrows > 0) {
			$rows = $conn->readData_array($sql); $data = array();
			foreach($rows AS $row){
				if($row['fee_bal']>0){
					$data[] = array(
						"votehead"=>$row['vh_name'],
						"ttlfee"=>$row['total_fee'],
						"amtpaid"=>$row['amt_paid'],
						"arrears"=>$row['fee_bal']
					);
				}
			}
			$response = array("status"=>"success", "data"=>$data);
		}
		else{
			die("Error getting previous session data for $admno"); exit();
		}
		return $response;
	}

	// Get signatories
	$sql = "SELECT * FROM signatory WHERE designation = 'principal' ORDER BY rankpos ASC";
	$sigcount = $conn->numRows($sql);
	$signatories = $conn->readData_array($sql);

	$sql = $_SESSION['students']['sql'];
	$docname = $_SESSION['students']['docname'];
	$numrows = $_SESSION['students']['numrows'];

	if($conn->numRows($sql) > 0){
		//Start PDF page
		require_once("../../asset/tcpdf/tcpdf.php");

		$pdf = NEW TCPDF('P','mm','A5', true, 'UTF-8', false);
		
		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);
		$pdf->SetTitle('Fee Reminder');
		$pdf->SetSubject('Fee Reminder');
		$pdf->SetAuthor('Sirisia Boys');
		$pdf->SetCreator('PCC Solutions');
		$pdf->SetAutoPageBreak(true, 5);

		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			//Create a Page
			$pdf->AddPage();

			$pdf->SetMargins(10,10,10,true);

			//Insert letter-head
			$pdf->Image("../image/".$_SESSION['instimages']['letter_head'],11,7,130);
			$pdf->Ln(25);
			
			// PDF Report refferences
			$pdf->SetFont('Times', 'B', 10);
			$pdf->Cell(20,5,'Our Ref:',0);
			$pdf->Cell(80,5,'____________________',0);
			$pdf->Cell(10,5,'Date: ____________',0);
			$pdf->Cell(20,5,date('d-M-Y'),0);
			$pdf->Ln();

			$pdf->Cell(20,5,'Your Ref:',0);
			$pdf->Cell(20,5,'____________________',0);
			$pdf->Ln(10);

			// PDF Report title
			$pdf->SetFont('Times', 'B', 16);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(130,5,'FEE STATEMENT',0,0,'C');
			$pdf->Ln(10);

			$admno = $row['adm'];
			$name = $row['name'];
			$gender = $row['gender'];
			// $session = $row['session'];
			$class = $row['class'];

			$pdf->SetFont('Times', '', 12);
			$pdf->SetTextColor(0,0,0);
			$pdf->WriteHTMLCell(132,0,9,'',"<p>The following is a breakdown of $term $year fee arrears for;</p>",0,0);
			$pdf->Ln();

			$pdf->SetFont('Times','B',9);
			$pdf->Cell(15,5,'ADM. NO: ______',0);
			$pdf->SetFont('Times','',10);
			$pdf->Cell(12,5,' '.$admno,0);
			$pdf->SetFont('Times','B',9);
			$pdf->Cell(10,5,'NAME: _________________________________',0);
			$pdf->SetFont('Times','',8);
			$pdf->Cell(56,5,' '.strtoupper($name),0,0,'C');
			$pdf->SetFont('Times','B',9);
			$pdf->Cell(12,5,'CLASS: ________________',0);
			$pdf->SetFont('Times','',8);
			$pdf->Cell(30,5,' '.$class,0);
			$pdf->Ln(10);

			$sql = "SELECT votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id LEFT JOIN student ON student.adm = payment.adm INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level WHERE payment.term = '$term' AND payment.year = '$year' AND payment.adm = '$admno' GROUP BY student.adm, votehead.vh_name ORDER BY class ASC, payment.adm ASC";
			$numrows = $conn->numRows($sql);
			if ($numrows > 0) {
				$pdf->SetLineStyle(array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
				$pdf->SetFillColor(184,134,11);
				$pdf->SetTextColor(0,0,0);
				$pdf->SetFont('Times','B',9);
				$pdf->Cell(55,5,'VOTEHEAD',1, 0, 'L', 1, 0);
				$pdf->Cell(25,5,'TOTAL FEE',1, 0, 'L', 1, 0);
				$pdf->Cell(25,5,'AMT. PAID',1, 0, 'L', 1, 0);
				$pdf->Cell(25,5,'BALANCE',1, 0, 'L', 1, 0);
				$pdf->Ln();
				$rows = $conn->readData_array($sql);
				$prevbal = 0;
				$cum_arrears = 0;
				foreach($rows AS $row){
					$ttlbal = $row['fee_bal']+$prevbal;
					$cum_arrears += $ttlbal;
					$pdf->SetFont('Times','',9);
					$pdf->Cell(55,5,strtoupper($row['vh_name']),1,0);
					$pdf->Cell(25,5,"Ksh ".number_format($row['total_fee'], 2),1,0);
					$pdf->Cell(25,5,"Ksh ".number_format($row['amt_paid'], 2),1,0);
					$pdf->Cell(25,5,"Ksh ".number_format($ttlbal),1,0);
					$pdf->Ln();
				}

				$pdf->SetFont('Times','B',8);
				$pdf->Cell(105,5,$term." ".$year." arrears",1);
				$pdf->SetFont('Times','B',10);
				$pdf->Cell(25,5,"Ksh ".number_format($cum_arrears, 2),1); 
				$pdf->Ln();
			}

			// Get the sessions attended by the student since admission date
			$attended_sessions = getAttendedSessions("", "");
			if ($attended_sessions['status'] == "success") {
				$rows = $attended_sessions['attended_sessions'];

				$ttl_other_arrears = 0;

				foreach ($rows as $key => $session) {
					$this_session_id = $session['id'];
					$this_term = $session['term'];
					$this_year = $session['year'];
					$this_opening = $session['opening'];
					$this_closing = $session['closing'];

					$balances = processPreviousArrears($this_session_id, $admno);
					if($balances['status'] == "success"){
						// create a row for the session arrears

						$total_session_arrears = 0;
						foreach ($balances['data'] as $term_balance) {
							// Make rows with the voteheads and respective fee arrears as you accumulate
							$total_session_arrears += $term_balance['arrears'];

							$term_balance['arrears']==0?$arr="Cleared":$arr=$term_balance['arrears'];
							$pdf->SetFont('Times','',9);
							$pdf->Cell(55,5,$term_balance['votehead'],1,0);
							$pdf->Cell(25,5,"Ksh ".number_format($term_balance['ttlfee'], 2),1,0);
							$pdf->Cell(25,5,"Ksh ".number_format($term_balance['amtpaid'], 2),1,0);
							$pdf->Cell(25,5,"Ksh ".number_format($arr,2),1,0);
							$pdf->Ln();
						}
						$pdf->SetFont('Times','B',8);
						$pdf->Cell(105,5,$this_term." ".$this_year." arrears",1,0);
						$pdf->SetFont('Times','B',10);
						$pdf->Cell(25,5,"Ksh ".number_format($total_session_arrears, 2),1,0); 
						$pdf->Ln();

						$ttl_other_arrears += $total_session_arrears;
					}
				}
				$pdf->SetFont('Times','B',8);
				$pdf->Cell(105,5,strtoupper("total fee arrears"),1,0);
				$pdf->SetFont('Times','B',10);
				$pdf->Cell(25,5,"Ksh ".number_format($ttl_other_arrears+$cum_arrears, 2),1,0); 
				$pdf->Ln();
			}

			$pdf->Ln(8);
			$pdf->SetFont('Times', '', 13);
			$pdf->WriteHTMLCell(132,0,9,'','<p style="text-align: center;"><i>Kindly clear next term fees upon reporting:</i></p>',0,0);
			$pdf->Ln(8);

			$pdf->SetFont('Times', '', 10);
			$pdf->WriteHTMLCell(130,0,9,'','<p style="text-align: justify;"><b>NOTE: </b><i>All tution fees to be paid through the school Bank account. Fees in-kind is also allowed.</i></p>',0,0);
			$pdf->Ln();

			$pdf->Ln(8);


			// Display signatories
			$pdf->SetFont('Times','B',9);
			$pdf->Cell(130,5,'ACCOUNTS CLERK:',0); $pdf->Ln();
			$pdf->Cell(10,5,'Name: ____________________________',0);
			$pdf->SetFont('Times','',8);
			$pdf->Cell(50,5,' '.strtoupper($_SESSION['user']['displayname']),0);
			$pdf->SetFont('Times','B',9);
			$pdf->Cell(10,5,'Sign: _____________',0);
			$pdf->SetFont('Times','',8);
			$pdf->Cell(25,5,' ',0);
			$pdf->SetFont('Times','B',9);
			$pdf->Cell(10,5,'Date: ________________',0);
			$pdf->SetFont('Times','',8);
			$pdf->Cell(30,5,' '.strtoupper(date('d-M-Y')),0);
			$pdf->Ln(10);
				
			for($i=0; $i < $sigcount; $i++) { 
				$designation = strtoupper($signatories[$i]['designation']);
				$title = strtoupper($signatories[$i]['title']);
				$name = strtoupper($signatories[$i]['name']);
				$pdf->SetFont('Times','B',9);
				$pdf->Cell(130,5,$designation.':',0); $pdf->Ln();
				$pdf->Cell(10,5,'Name: ____________________________',0);
				$pdf->SetFont('Times','',8);
				$pdf->Cell(50,5,' '.$title.' '.$name,0);
				$pdf->SetFont('Times','B',9);
				$pdf->Cell(10,5,'Sign: _____________',0);
				$pdf->SetFont('Times','',8);
				$pdf->Cell(25,5,' ',0);
				$pdf->SetFont('Times','B',9);
				$pdf->Cell(10,5,'Date: ________________',0);
				$pdf->SetFont('Times','',8);
				$pdf->Cell(30,5,' '.strtoupper(date('d-M-Y')),0);
				$pdf->Ln(10);
			}

			$pdf->SetFont('Times', '', 13);
			$pdf->SetFillColor(0,0,255);
			$pdf->WriteHTMLCell(132,0,9,'','<small style="text-align: center; color: blue;"><i>This fee reminder is system generated; therefore not valid without the school official stamp.</i></small>',0,0);
		}
	}

	$pdf->Output($docname);
}
?>