function edit(request, obj, sn, column) {
    var values = {
        request : request,
        sn 		: sn,
        column 	: column,
        value 	: obj.innerHTML
    }
    $.ajax({
        type: "POST",
        url: "../inc/edit.php",
        data: values,
        dataType: 'json',
        success: function(response){
            if (response) {
                $(obj).closest("td").css({"border":"2px solid darkcyan", "color":"darkcyan"})
            }
            else{
            	$(obj).closest("td").css({"border":"2px solid red", "color":"red"})
            }
        },
       	error: function(){
       		$(obj).closest("td").css({"border":"2px solid red", "color":"red"})
       	}
   });
}

function deleteRecord(obj, request, table, column, value){
	var values = {
		request:request,
		table:table,
		column:column, 
		value:value
	}
	if (confirm("Are you sure you want to delete this "+table+"?")) {
		$.ajax({
			type: 'post',
			url: '../inc/delete.php',
			data: values,
			dataType: 'json',
			success: function(response){
				if (response.status == 'success') { Toast.fire({icon:"success", title: response.message}) }
				else{ Toast.fire({icon:"error", title: response.message}) }
			},
			error: function(response){ toastr.error(response.message) }
		})
		$(obj).parents('tr').remove();
	}
}

function download(report, container, obj){
	var request = ''; 
	var adm_no = ''; 
	var class_name = ''; 
	var course = ''; 
	var level = '';
	var department = ''; 
	var data = '';

	switch(report){
		case 'department_transcript': department = $(obj).attr('id'); data = {request:report, department:department}; break;
		case 'course_transcript': course = $(obj).attr('name'); level = $(obj).attr('id'); data = {request:report, course:course, level:level}; break;
		case 'class_transcript': class_name = $(obj).attr('id'); data = {request:report, class_name:class_name}; break;
		case 'student_transcript': adm_no = $(obj).attr('id'); data = {request:report, adm_no:adm_no}; break;
		case 'sessionwise_analysis_report': data = {request:report}; break;
		case 'departmental_analysis_report': data = {request:report}; break;
		case 'coursewise_analysis_report': data = {request:report}; break;
		case 'classwise_analysis_report': data = {request:report}; break;
		case 'courseunitwise_analysis_report': data = {request:report}; break;
		case 'marklist': data = {request:report}; break;
		case 'marksheet': data = {request:report}; break;
		case 'passlist': data = {request:report}; break;
		case 'refferlist': data = {request:report}; break;
		case 'studentlist': data = {request:report}; break;
		case 'trainerlist': data = {request:report}; break;
			
		case 'my_identification_card': data = {request:report}; break;
		case 'my_personal_timetable': data = {request:report}; break;
		case 'class_attendance_card': data = {request:report}; break;
		case 'exam_attendance_card': data = {request:report}; break;
		case 'academic_transcript': data = {request:report}; break;
		case 'fee_payment_statement': data = {request:report}; break;

		default: Toast.fire({icon:'info', title:'Unable to handle request'})
	}
	$.ajax({
		url: '../inc/request.php',
		method: 'post',
		data: data,
		dataType: 'json',
		success: function(response){
			var filename = '';
			if (response.status == 'success') {
				$(container).html('<iframe id="ifrm" style="width: 100%; height: 100vh; border: 2px solid orange;"></iframe>');
    			$("#ifrm").attr("src", "../inc/request.php?request="+response.filename);
			}else{ Toast.fire({icon:'error', title:response.message}) }
		},
		error: function(response){ Toast.fire({icon:'error', title:'Error loading '+report}) }
	})
}