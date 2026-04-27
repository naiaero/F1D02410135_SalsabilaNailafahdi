<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Card</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 150px;
        }

        body.tema-gelap {
            background-color: #333333;
            color: white;
        }

        .judul-form {
            background-color: navy;
            color: white;
            font-weight: bold;
            height: 50px;
            display: flex;
            align-items: center;
        }

        .judul-form p {
            margin-left: 10px;
        }

        .form-container {
            display: flex;
            align-items: center;
            margin: 20px;
            font-weight: bold;
        }
        
        section {
            border: 1px solid;
        }

        body.tema-gelap section {
            border-color: white;
        }

        button {
            font-weight: bold;
            font-size: medium;
            border-radius: 2px;
            border: none;
            padding: 10px;
        }

        .simpan {
            background-color: green;
            color: white;
            width: 100px;
            margin-right: 10px;
        }

        .ubah-tema {
            background-color: orange;
            width: 150px;
        }

        input {
            padding: 10px;
            width: 300px;
        }

        .pesan {
            font-weight: normal;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const labelNama = document.getElementById("label-nama");
            const inputNama = document.getElementById("input-nama");
            const btnSimpan = document.getElementById("btn-simpan");
            const pesanValidasi = document.getElementById("pesan-validasi");

            btnSimpan.addEventListener("click", function(event) {
                event.preventDefault();
                const teksInput = inputNama.value;

                if(teksInput.trim() === "") {
                    pesanValidasi.innerText = "Nama tidak boleh kosong";
                    pesanValidasi.style.color = "red";
                } else {
                    labelNama.innerText = "Nama: " + teksInput;

                    pesanValidasi.innerText = "Nama berhasil diubah";
                    pesanValidasi.style.color = "green";

                    inputNama.value = ""
                }
            });

            const btnTema = document.getElementById("btn-tema");
            const bodyHalaman = document.body;

            btnTema.addEventListener("click", function() {
                bodyHalaman.classList.toggle("tema-gelap");

                if (bodyHalaman.classList.contains("tema-gelap")) {
                    pesanValidasi.innerText = "Tema berhasil diubah ke mode gelap";
                    pesanValidasi.style.color = "#0056b3";
                } else {
                    pesanValidasi.innerText = "Tema berhasil diubah ke mode terang"
                    pesanValidasi.style.color = "green";
                }
            });
        });
    </script>
</head>
<body>
    <div class="judul-form">
        <p>Student Card</p>
    </div>
    <section>
        <div class="form-container">
            <form action="">
                <div class="form-group">
                    <label id="label-nama" for="">Nama: -</label>
                    <br><br>
                    <input id="input-nama" type="text" placeholder="Masukkan nama">
                </div>
                <br>
                <button id="btn-simpan" class="simpan">Simpan</button>
                <button id="btn-tema" type="button" class="ubah-tema">Ubah Tema</button>

                <br><br>

                <div id="pesan-validasi" class="pesan">
                    
                </div>
            </form>
        </div>
    </section>
</body>
</html>