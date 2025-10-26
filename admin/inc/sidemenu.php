      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-circle"></i>
            <p>
            Trainers
            <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
            <a href="#" class="nav-link" id=trainer_list>
              <i class="far fa-circle nav-icon"></i>
              <p>Trainer list</p>
            </a>
            </li>
            
            <li class="nav-item">
              <a href="#" class="nav-link" id=assign_units>
                <i class="far fa-circle nav-icon"></i>
                <p>Assign Units</p>
              </a>
            </li>
          </ul>
        </li>
        
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>
            Students
            <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link" id=trainee_list>
                <i class="far fa-circle nav-icon"></i>
                <p>Student list</p>
              </a>
            </li> 
            <li class="nav-item">
              <a href="#" class="nav-link" id=std_class_map>
                <i class="far fa-circle nav-icon"></i>
                <p>Map to class</p>
              </a>
            </li> 
            <li class="nav-item">
              <a href="#" class="nav-link" id=promotion_request>
                <i class="far fa-circle nav-icon"></i>
                <p>Promotion</p>
              </a>
            </li>
          </ul>
        </li>
		  
		  <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-school"></i>
          <p>
            Departments
            <i class="right fas fa-angle-left"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="#" class="nav-link" id=department_list>
              <i class="far fa-circle nav-icon"></i>
              <p>Review list</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link" id=assign_hod>
              <i class="far fa-circle nav-icon"></i>
              <p>Assign H.O.Ds</p>
            </a>
          </li>
    
        </ul>
      </li>

			<li class="nav-item">
        <a href="#" class="nav-link" id=course_list>
          <i class="nav-icon fas fa-award"></i>
          <p>Manage Courses </p>
        </a>
      </li>

      <li class="nav-item">
        <a href="#" class="nav-link" id=class_list>
          <i class="nav-icon fas fa-chalkboard-teacher "></i>
          <p>Manage Classes</p>
        </a>
      </li>

      <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
            <i class="nav-icon fas fa-book"></i>
            <p>
              Course Units
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">

          <li class="nav-item">
            <a href="#" class="nav-link" id=unit_list>
              <i class="far fa-circle nav-icon"></i>
              <p>Manage Course Units</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link" id=unit_assessment_type>
              <i class="far fa-circle nav-icon"></i>
              <p>Unit Assessment Type</p>
            </a>
          </li>
        </ul>
      </li>     	 

      <!-- <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-folder"></i>
          <p> Attendance </p>
          <i class="right fas fa-angle-left"></i>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="#" class="nav-link" id="mark_exam_register">
              <i class="far fa-circle nav-icon"></i>
              <p>Mark Register</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" id="update_exam_register">
              <i class="far fa-circle nav-icon"></i>
              <p>Update Register</p>
            </a>
          </li>
          
        </ul>
      </li> -->

		  <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-poll"></i>
          <p>
            Marks
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
        <?php
        $sql = "SELECT * FROM mark_entry_date WHERE year = '$year' AND term = '$term'";
        if($conn->numRows($sql)>=1){
          $_SESSION['mark_entry_status'] = $conn->readData_array($sql)[0]['status'];
          $status = $_SESSION['mark_entry_status'];
          if ($status == "Open") { ?>
		      <li class="nav-item">
            <a href="#" class="nav-link" id=mark_entry>
              <i class="far fa-circle nav-icon"></i>
              <p>Enter Marks</p>
            </a>
          </li>
        <?php } } ?>
          
          <li class="nav-item">
            <a href="#" class="nav-link" id=move_mark>
              <i class="far fa-circle nav-icon"></i>
              <p>Move Marks</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link" id=publish_mark>
              <i class="far fa-circle nav-icon"></i>
              <p>Publish Marks</p>
            </a>
          </li>

        </ul>
			</li>

			<li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-atom"></i>
        <p>
          Generate
          <i class="right fas fa-angle-left"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-folder-open"></i>
            <p>
              Transcripts
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link" id=transcript_per_department>
                <i class="far fa-file nav-icon"></i>
                <p>Per department</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link" id=transcript_per_course>
                <i class="far fa-file nav-icon"></i>
                <p>Per Course</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link" id=transcript_per_class>
                <i class="far fa-file nav-icon"></i>
                <p>Per Class</p>
              </a>
            </li>
            
            <li class="nav-item">
              <a href="#" class="nav-link" id=transcript_per_student>
                <i class="far fa-file nav-icon"></i>
                <p>Per Student</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-folder-open"></i>
            <p>
              Analysis Report
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link" id=analysis_per_session>
                <i class="far fa-file nav-icon"></i>
                <p>Analysis Per Session</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=analysis_per_department>
                <i class="far fa-file nav-icon"></i>
                <p>Departmental Analysis</p>
              </a>
            </li>
            
            <!-- <li class="nav-item">
              <a href="#" class="nav-link" id=analysis_per_course>
                <i class="far fa-file nav-icon"></i>
                <p>Analysis per Course</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link" id=analysis_per_class>
                <i class="far fa-file nav-icon"></i>
                <p>Analysis per Class</p>
              </a>
            </li>
            
            <li class="nav-item">
              <a href="#" class="nav-link" id=analysis_per_unit>
                <i class="far fa-file nav-icon"></i>
                <p>Analysis per Unit</p>
              </a>
            </li> -->
            
            <li class="nav-item">
              <a href="#" class="nav-link" id=competent_student_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Competent Students</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link" id=incompetent_student_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Incompetent Students</p>
              </a>
            </li>

          </ul>
        </li>
   
        <!-- <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-folder-open"></i>
            <p>
              Miscellaneous
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link" id=students_report_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Registered Trainees</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=trainers_report_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Registered Trainers</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=courses_offered_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Courses Offered</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=course_unit_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Units per Course</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id="class_attendance_pdf">
                <i class="far fa-file nav-icon"></i>
                <p>Class Attendance</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id="exam_attendance_pdf">
                <i class="far fa-file nav-icon"></i>
                <p>Exam Attendance</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=unsubmitted_marks>
                <i class="far fa-file nav-icon"></i>
                <p>Unsubmitted Marks</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" id=mark_list_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Mark Lists</p>
              </a>
            </li>
           
            <li class="nav-item">
              <a href="#" class="nav-link" id=mark_sheet_pdf>
                <i class="far fa-file nav-icon"></i>
                <p>Mark Sheets</p>
              </a>
            </li>
          </ul>
        </li> -->
        
			 </ul>
			</li>
    </ul>
 </nav>