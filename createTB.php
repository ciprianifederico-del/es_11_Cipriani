<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <form action='messageDB.php' method='post'>
            <label>nameTB <br> 
                <input type='text'name='nomeTB'>
            </label> <br>
            <label>nameRecord <br> 
                <input type='text'name='nomeR'>
            </label> <br>
            <label>type 
                <select>
                    <option value='INT'>INT</option>
                    <option value='VARCHAR'>VARCHAR</option>
                    <option value='BIT'>BIT</option>
                    <option value='DATE'>DATE</option>
                </select>
            </label> <br>
            <label>PK<input type="checkbox"name='PK'></label>
            <label>NN<input type="checkbox"name='NN'></label>
            <label>UQ<input type="checkbox"name='uQ'></label>
            <label>BIN<input type="checkbox"name='BIN'></label>
            <label>UN<input type="checkbox"name='UN'></label>
            <label>ZF<input type="checkbox"name='ZF'></label>
            <label>AI<input type="checkbox"name='AI'></label>
            <label>G<input type="checkbox"name='G'></label>
            <div id="campiAggiuntivi">

            </div>
            <button type="button" id="aggiungiBtn">Aggiungi</button>
            <input type='submit'>
        </form>
        <script>
            const button = document.getElementById("aggiungiBtn");
            const div = document.getElementById("campiAggiuntivi")
            
            function aggiungi () {
                const nuovoInput = document.createElement("div")
                nuovoInput.innerHTML = `<label>nameRecord <br> 
                    <input type='text'name='nomeR'>
                    </label> <br>
                    <label>type 
                        <select>
                            <option value='INT'>INT</option>
                            <option value='VARCHAR'>VARCHAR</option>
                            <option value='BIT'>BIT</option>
                            <option value='DATE'>DATE</option>
                        </select>
                    </label> <br>
                    <label>PK<input type="checkbox"name='PK'></label>
                    <label>NN<input type="checkbox"name='NN'></label>
                    <label>UQ<input type="checkbox"name='uQ'></label>
                    <label>BIN<input type="checkbox"name='BIN'></label>
                    <label>UN<input type="checkbox"name='UN'></label>
                    <label>ZF<input type="checkbox"name='ZF'></label>
                    <label>AI<input type="checkbox"name='AI'></label>
                    <label>G<input type="checkbox"name='G'></label>`
                    div.appendChild(nuovoInput)
            }
            button.addEventListener("click",aggiungi)
        </script>
</body>
</html>