const api = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json'
    }
});

const message = document.getElementById('message');
const studentList = document.getElementById('studentList');

function getInputData() {
    return {
        nim: document.getElementById('nim').value.trim(),
        nama: document.getElementById('nama').value.trim(),
        kodeMk: document.getElementById('kodeMk').value.trim(),
        namaMk: document.getElementById('namaMk').value.trim(),
        sks: document.getElementById('sks').value.trim()
    };
}

function showMessage(text, type = 'success') {
    message.innerHTML = `<div class="${type}">${text}</div>`;
}

function clearMessage() {
    message.innerHTML = '';
}

function showError(error) {
    if (error.response) {
        const data = error.response.data;

        if (data.errors) {
            let html = '<div class="error"><strong>Validasi gagal:</strong><ul>';
            Object.values(data.errors).forEach(arr => {
                arr.forEach(msg => {
                    html += `<li>${msg}</li>`;
                });
            });
            html += '</ul></div>';
            message.innerHTML = html;
        } else {
            message.innerHTML = `<div class="error">${data.message || 'Terjadi error'}</div>`;
        }
    } else {
        message.innerHTML = `<div class="error">${error.message}</div>`;
    }
}

function renderStudents(students) {
    studentList.innerHTML = '';

    if (!Array.isArray(students)) {
        students = [students];
    }

    if (students.length === 0) {
        studentList.innerHTML = '<p>Data mahasiswa belum tersedia.</p>';
        return;
    }

    students.forEach(student => {
        let mkHtml = '<p>Tidak ada mata kuliah.</p>';

        if (student.mataKuliah && student.mataKuliah.length > 0) {
            mkHtml = '<ul>';
            student.mataKuliah.forEach(mk => {
                mkHtml += `<li>${mk.kode} - ${mk.nama} (${mk.sks} SKS)</li>`;
            });
            mkHtml += '</ul>';
        }

        studentList.innerHTML += `
            <div class="student-card">
                <p><strong>NIM:</strong> ${student.nim}</p>
                <p><strong>Nama:</strong> ${student.nama}</p>
                <p><strong>Mata Kuliah:</strong></p>
                ${mkHtml}
            </div>
        `;
    });
}

function getStudents() {
    clearMessage();

    api.get('/students')
        .then(res => {
            showMessage(res.data.message);
            renderStudents(res.data.data);
        })
        .catch(showError);
}

function saveStudent() {
    clearMessage();

    const input = getInputData();

    if (!input.nim || !input.nama || !input.kodeMk || !input.namaMk || !input.sks) {
        showMessage('Semua field wajib diisi.', 'error');
        return;
    }

    api.post('/students', {
        nim: input.nim,
        nama: input.nama,
        mataKuliah: [{
            kode: input.kodeMk,
            nama: input.namaMk,
            sks: Number(input.sks)
        }]
    })
        .then(res => {
            showMessage(res.data.message);
            renderStudents(res.data.data);
        })
        .catch(showError);
}

function updateStudentName() {
    clearMessage();

    const input = getInputData();

    if (!input.nim || !input.nama) {
        showMessage('NIM dan nama harus diisi.', 'error');
        return;
    }

    api.patch(`/students/${input.nim}`, {
        nama: input.nama
    })
        .then(res => {
            showMessage(res.data.message);
            renderStudents(res.data.data);
        })
        .catch(showError);
}

function deleteStudent() {
    clearMessage();

    const input = getInputData();

    if (!input.nim) {
        showMessage('NIM harus diisi.', 'error');
        return;
    }

    api.delete(`/students/${input.nim}`)
        .then(res => {
            showMessage(res.data.message);
            studentList.innerHTML = ''; // kosongkan list
        })
        .catch(showError);
}