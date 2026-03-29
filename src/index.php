<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข้อมูลสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4"><i class="fas fa-users"></i> ระบบจัดการข้อมูลสมาชิก</h2>
    <p class="text-center text-muted mb-4">Member Management System | final_67704766</p>

    <!-- ฟอร์มเพิ่มข้อมูล -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle"></i> เพิ่มข้อมูลสมาชิกใหม่
        </div>
        <div class="card-body">
            <form id="addForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                        <input type="text" class="form-control" id="member_id" name="member_id" placeholder="เช่น 41970334" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="เช่น อ.ศรทัศน์ อินทรบุตร" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">คณะต้นสังกัด</label>
                        <input type="text" class="form-control" id="faculty" name="faculty" placeholder="เช่น คณะเทคโนโลยีสารสนเทศ" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-save"></i> บันทึก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ตารางแสดงข้อมูล -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-table"></i> รายชื่อสมาชิกทั้งหมด
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width:5%">#</th>
                        <th style="width:15%">รหัส</th>
                        <th style="width:25%">ชื่อ-นามสกุล</th>
                        <th style="width:25%">คณะต้นสังกัด</th>
                        <th style="width:15%">วันที่เพิ่ม</th>
                        <th style="width:15%" class="text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody id="memberTable">
                    <tr><td colspan="6" class="text-center py-3">กำลังโหลดข้อมูล...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal แก้ไขข้อมูล -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-edit"></i> แก้ไขข้อมูลสมาชิก</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                        <input type="text" class="form-control" id="edit_member_id" name="member_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" class="form-control" id="edit_fullname" name="fullname" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">คณะต้นสังกัด</label>
                        <input type="text" class="form-control" id="edit_faculty" name="faculty" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

<script>
$(document).ready(function() {
    loadMembers();

    // โหลดข้อมูลสมาชิก
    function loadMembers() {
        $.post('action/member_action.php', { action: 'read' }, function(res) {
            let rows = '';
            if (res.status === 'success' && res.data.length > 0) {
                res.data.forEach(function(m, i) {
                    rows += `<tr>
                        <td>${i + 1}</td>
                        <td>${m.member_id}</td>
                        <td>${m.fullname}</td>
                        <td>${m.faculty}</td>
                        <td>${m.created_at}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning btn-edit"
                                data-id="${m.id}" data-member_id="${m.member_id}"
                                data-fullname="${m.fullname}" data-faculty="${m.faculty}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${m.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                });
            } else {
                rows = '<tr><td colspan="6" class="text-center py-3">ไม่พบข้อมูลสมาชิก</td></tr>';
            }
            $('#memberTable').html(rows);
        }, 'json');
    }

    // เพิ่มข้อมูล
    $('#addForm').on('submit', function(e) {
        e.preventDefault();
        $.post('action/member_action.php', {
            action: 'create',
            member_id: $('#member_id').val(),
            fullname: $('#fullname').val(),
            faculty: $('#faculty').val()
        }, function(res) {
            if (res.status === 'success') {
                $.alert({ title: 'สำเร็จ', content: res.message, type: 'green' });
                $('#addForm')[0].reset();
                loadMembers();
            } else {
                $.alert({ title: 'ผิดพลาด', content: res.message, type: 'red' });
            }
        }, 'json');
    });

    // เปิด Modal แก้ไข
    $(document).on('click', '.btn-edit', function() {
        $('#edit_id').val($(this).data('id'));
        $('#edit_member_id').val($(this).data('member_id'));
        $('#edit_fullname').val($(this).data('fullname'));
        $('#edit_faculty').val($(this).data('faculty'));
        new bootstrap.Modal('#editModal').show();
    });

    // บันทึกการแก้ไข
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        $.post('action/member_action.php', {
            action: 'update',
            id: $('#edit_id').val(),
            member_id: $('#edit_member_id').val(),
            fullname: $('#edit_fullname').val(),
            faculty: $('#edit_faculty').val()
        }, function(res) {
            if (res.status === 'success') {
                $.alert({ title: 'สำเร็จ', content: res.message, type: 'green' });
                bootstrap.Modal.getInstance('#editModal').hide();
                loadMembers();
            } else {
                $.alert({ title: 'ผิดพลาด', content: res.message, type: 'red' });
            }
        }, 'json');
    });

    // ลบข้อมูล (ใช้ jQuery Confirm)
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        $.confirm({
            title: 'ยืนยันการลบ',
            content: 'คุณต้องการลบข้อมูลสมาชิกนี้หรือไม่?',
            type: 'red',
            buttons: {
                ยืนยัน: {
                    btnClass: 'btn-red',
                    action: function() {
                        $.post('action/member_action.php', { action: 'delete', id: id }, function(res) {
                            if (res.status === 'success') {
                                $.alert({ title: 'สำเร็จ', content: res.message, type: 'green' });
                                loadMembers();
                            } else {
                                $.alert({ title: 'ผิดพลาด', content: res.message, type: 'red' });
                            }
                        }, 'json');
                    }
                },
                ยกเลิก: function() {}
            }
        });
    });
});
</script>

</body>
</html>
