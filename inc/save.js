function showModal(modalID) {
    $(modalID).modal({ backdrop: 'static', keyboard: false, display: true });
    $(modalID).on('shown.bs.modal', function() {
        $(this).find('select.select2').each(function() {
            $(this).select2({
                dropdownParent: $(this).parent(),
                placeholder: '--select--',
                allowClear: true,
                width: '100%'
            });
        });

        $(this).on('scroll', function() {
            $('.select2-container--open').each(function() {
                let select = $(this).prev('select');
                select.select2('close').select2('open');
            });
        });
    });

    $(modalID).on('hidden.bs.modal', function() {
        $(this).find('select.select2').each(function() {
            $(this).select2('destroy');
        });
    });
}

function hideModal(modalID) {
    $(modalID).modal("hide");
}

// Form data submission function
function submitData(form, rules, messages, url, method, modalID) {
    $.validator.setDefaults({
        submitHandler: function() {
            $.ajax({
                url: url,
                method: method,
                data: $(form).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        Toast.fire({ icon: 'success', title: response.message })
                        $(form).trigger('reset');
                        hideModal(modalID);
                    } else {
                        Toast.fire({ icon: 'error', title: response.message })
                    }
                },
                error: function() {
                    Toast.fire({ icon: 'error', title: response.message })
                }
            })
        }
    });

    $(form).validate({
        rules: rules,
        messages: messages,
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    })
}

// Add new institution
function saveInstitution() {
    var form = document.querySelector('#frmNewInstitution');
    var rules = {
        txtcode: { required: true, maxlength: 6 },
        txtname: { required: true },
        txtabbrev: { required: true, maxlength: 25 },
        txttype: { required: true },
        txtemail1: { required: true, email: true },
        txtemail2: { required: true, email: true },
        txttel1: { required: true, number: true, minlength: 10, maxlength: 10 },
        txttel2: { required: true, number: true, minlength: 10, maxlength: 10 },
        txtaddress: { required: true },
        txtwebsite: { required: true },
        txthasbranch: { required: true },
        txtregdate: { required: true }
    };
    var messages = {
        txtcode: { required: "This field is required", maxlength: "Accepts at most 6 characters" },
        txtname: { required: "This field is required" },
        txtabbrev: { required: "This field is required", maxlength: "Accepts at most 25 characters" },
        txttype: { required: "This field is required" },
        txtemail1: { required: "This field is required", email: "Invalid email address" },
        txtemail2: { required: "This field is required", email: "Invalid email address" },
        txttel1: { required: "This field is required", number: "Invalid number", minlength: "Accepts at least 10 characters", maxlength: "Accepts at most 10 characters" },
        txttel2: { required: "This field is required", number: "Invalid number", minlength: "Accepts at least 10 characters", maxlength: "Accepts at most 10 characters" },
        txtaddress: { required: "This field is required" },
        txtwebsite: { required: "This field is required" },
        txthasbranch: { required: "This field is required" },
        txtregdate: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewInstitution');
}

// Add New User
function saveUser() {
    var form = document.querySelector('#frmNewUser');
    var rules = {
        userroll: { required: true },
        displayname: { required: true },
        alias: { required: true, maxlength: 20 },
        new_password: { required: true }
    };
    var messages = {
        userroll: { required: "This field is required" },
        displayname: { required: "This field is required" },
        alias: { required: "This field is required", maxlength: "Accepts at most 20 characters" },
        new_password: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewUser');
}

// Add new department
function saveDepartment() {
    var form = document.querySelector('#frmNewDepartment');
    var rules = {
        deptcode: { required: true, number: true, minlength: 3, maxlength: 3 },
        deptname: { required: true },
        deptabbrev: { required: true, maxlength: 5 }
    };
    var messages = {
        deptcode: { required: "This field is required", number: "Invalid number", minlength: "Accepts 3 numbers", maxlength: "Accepts 3 numbers" },
        deptname: { required: "This field is required" },
        abbrev: { required: "This field is required", maxlength: "Accepts 5 characters" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewDepartment');
}

function saveTrainer() {
    var form = document.querySelector('#frmNewTrainer');
    var rules = {
        tr_dept: { required: true },
        tr_fname: { required: true, maxlength: 25 },
        tr_lname: { required: true, maxlength: 25 },
        tr_gender: { required: true },
        tr_email: { required: true, email: true },
        tr_contact: { required: true, number: true, minlength: 10, maxlength: 10 },
        tr_emplterms: { required: true }
    };
    var messages = {
        tr_dept: { required: "This field is required" },
        tr_fname: { required: "This field is required", maxlength: "Accepts at most 25 characters" },
        tr_lname: { required: "This field is required", maxlength: "Accepts at most 25 characters" },
        tr_gender: { required: "This field is required" },
        tr_email: { required: "This field is required", email: "Invalid email address" },
        tr_contact: { required: "This field is required", number: "Invalid phone number", minlength: "Accepts at only 10 numbers", maxlength: "Accepts at most 10 numbers" },
        tr_emplterms: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewTrainer');
}

function saveStudent() {
    var form = document.querySelector('#frmNewStudent');
    var rules = {
        std_course: { required: true },
        std_level: { required: true },
        std_intake: { required: true },
        std_adm: { required: true, maxlength: 10 },
        std_name: { required: true, maxlength: 60 },
        std_gender: { required: true },
        std_dob: { required: true },
        std_doa: { required: true },
        std_email: { required: true, email: true },
        std_idno: { required: true, number: true, minlength: 8, maxlength: 8 },
        std_contact: { required: true, number: true, pattern: /^(01|07)\d{8}$/, minlength: 10, maxlength: 10 }
    };
    var messages = {
        std_course: { required: "select item from list" },
        std_level: { required: "select item from list" },
        std_intake: { required: "select item from list" },
        std_adm: { required: "This field is required", maxlength: "Admission too long" },
        std_name: { required: "This field is required", maxlength: "Name is too long" },
        std_gender: { required: "This field is required" },
        std_dob: { required: "This field is required" },
        std_doa: { required: "This field is required" },
        std_email: { required: "This field is required", email: "Invalid email address" },
        std_idno: { required: "This field is required", number: "Invalid ID number", minlength: "ID No too short", maxlength: "ID No too long" },
        std_contact: { required: "This field is required", number: "Invalid Phone number", pattern: "Must begin with 07 or 01", minlength: "Phone number too short", maxlength: "Phone number too long" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewStudent');
}

function saveCourse() {
    var form = document.querySelector('#frmNewProgram');
    var rules = {
        c_dept: { required: true },
        c_type: { required: true },
        c_code: { required: true, maxlength: 20 },
        c_title: { required: true },
        c_level: { required: true },
        c_abbrev: { required: true },
        no_terms: { required: true },
        exambody: { required: true }
    };
    var messages = {
        c_code: { required: "This field is required", maxlength: "Accepts at most 20 characters" },
        c_title: { required: "This field is required" },
        c_level: { required: "This field is required" },
        no_terms: { required: "This field is required" },
        c_dept: { required: "This field is required" },
        c_type: { required: "This field is required" },
        c_abbrev: { required: "This field is required" },
        exambody: { required: "This field is required" }
    };

    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewProgram');
}

function saveUnit() {
    var form = document.querySelector('#frmNewUnit');
    var rules = {
        u_ccode: { required: true },
        unit_assessed_from: { required: true },
        unit_assessed_to: { required: true },
        unitcode: { required: true },
        unitname: { required: true },
        category: { required: true },
        duration: { required: true, number: true },
        factors: { required: true, number: true }
    };
    var messages = {
        u_ccode: { required: "This field is required" },
        unitcode: { required: "This field is required" },
        unitname: { required: "This field is required" },
        category: { required: "Please select an item from the list" },
        duration: { required: "This field is required", number: "Invalid digit" },
        factors: { required: "This field is required", number: "Invalid number" },
        unit_assessed_from: { required: "Please select an item from the list" },
        unit_assessed_to: { required: "Please select an item from the list" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewUnit');
}

function saveClass() {
    var form = $('#frmNewClass');

    var rules = {
        cl_course: { required: true },
        cl_level: { required: true },
        cl_year: { required: true, number: true, maxlength: 4 },
        cl_intake: { required: true }
    };
    var messages = {
        cl_course: { required: "This field is required" },
        cl_level: { required: "Please select course" },
        cl_year: { required: "This field is required", number: "Must be a number", maxlength: "Invalid year" },
        cl_intake: { required: "Select intake" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewClass');
}

function assignDeptHOD() {
    var form = $('#frmAssignHODs');

    var rules = {
        department: { required: true },
        hod_name: { required: true },
        hod_roll: { required: true }
    };
    var messages = {
        department: { required: "Please select department" },
        hod_name: { required: "Please select trainer" },
        hod_roll: { required: "Please select hod roll" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '');
}

function saveExam() {
    var form = $('#frmNewExam');
    var rules = {
        excode: { required: true },
        exname: { required: true },
        exno: { required: true }
    };
    var messages = {
        excode: { required: "Exam code is mandatory" },
        exname: { required: "Exam name is mandatory" },
        exno: { required: "Please enter exam no" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#NewExam');
}

// Finance module
function saveVotehead() {
    var form = document.querySelector('#frmNewVotehead');
    var rules = {
        txtvhid: { required: true, maxlength: 3 },
        txtvhname: { required: true, maxlength: 100 }
    };
    var messages = {
        txtvhid: { required: "This field is required", maxlength: "Maximum lenghth is 3 characters" },
        txtvhname: { required: "This field is required", maxlength: "Maximum lenghth is 100 characters" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#newVotehead');
}

function saveVoteheadFee() {
    var form = document.querySelector('#frmNewVoteheadFee');
    var rules = {
        txtvotehead: { required: true },
        txtamount: { required: true, number: true }
    };
    var messages = {
        txtvotehead: { required: "This field is required" },
        txtamount: { required: "This field is required", number: "Invalid amount" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#newVoteheadFee');
}

function savePayment() {
    var form = document.querySelector('#frmNewPayment');
    var rules = {
        txtadmno: { required: true },
        txtamt: { required: true, number: true },
        txtvh: { required: true },
        txtdate: { required: true },
        txtmethod: { required: true }
    };
    var messages = {
        txtadmno: { required: "This field is required" },
        txtamt: { required: "This field is required", number: "Invalid amount" },
        txtvh: { required: "This field is required" },
        txtdate: { required: "This field is required" },
        txtmethod: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#newPayment');
}

function saveExpense() {
    var form = document.querySelector('#frmNewExpense');
    var rules = {
        expdate: { required: true },
        expreason: { required: true },
        expamt: { required: true, number: true },
        expacc: { required: true }
    };
    var messages = {
        expdate: { required: "This field is required" },
        expreason: { required: "This field is required" },
        expamt: { required: "This field is required", number: "Invalid amount" },
        expacc: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#newExpense');
}

function saveNewTerm() {
    var form = document.querySelector('#frmCreateNewTerm');
    var rules = {
        term: { required: true },
        year: { required: true },
        opening: { required: true },
        closing: { required: true }
    };
    var messages = {
        term: { required: "This field is required" },
        year: { required: "This field is required" },
        opening: { required: "This field is required" },
        closing: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/save.php', 'POST', '#CreateNewTerm');
}

function closeSession() {
    if (confirm("Do you really want to close this term session?")) {
        $.ajax({
            url: '../inc/edit.php',
            method: 'post',
            data: { request: "closeSession" },
            dataType: 'json',
            success: function(response) {
                if (response.status == 'success') { window.location.reload() } else { Toast.fire({ icon: 'error', title: response.message }) }
            },
            error: function() { Toast.fire({ icon: 'error', title: response.message }) }
        })
    }
}

function btnUpdateSession() {
    var form = document.querySelector('#frmSetTerm');
    var rules = {
        txtopening: { required: true },
        txtclosing: { required: true }
    };
    var messages = {
        txtopening: { required: "This field is required" },
        txtclosing: { required: "This field is required" }
    };
    submitData(form, rules, messages, '../inc/edit.php', 'POST', '');
}