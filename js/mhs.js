const API = "https://jsonplaceholder.typicode.com/users";

// CREATE
function tambahMhs() {
    fetch(API, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: document.getElementById("nama").value,
            email: document.getElementById("email").value
        })
    })
    .then(res => res.json())
    .then(() => {
        document.getElementById("info").innerText = "Mahasiswa berhasil ditambahkan";
    });
}

// READ
function bacaMhs() {
    fetch(API)
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById("list");
            list.innerHTML = "";
            data.forEach(m => {
                list.innerHTML += `<li>${m.id} - ${m.name}</li>`;
            });
        });
}

// UPDATE
function updateMhs() {
    let id = document.getElementById("id").value;
    fetch(`${API}/${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: document.getElementById("nama").value
        })
    })
    .then(res => res.json())
    .then(() => {
        document.getElementById("info").innerText = "Data mahasiswa diperbarui";
    });
}

// DELETE
function hapusMhs() {
    let id = document.getElementById("id").value;
    fetch(`${API}/${id}`, {
        method: "DELETE"
    })
    .then(() => {
        document.getElementById("info").innerText = "Mahasiswa berhasil dihapus";
    });
}
