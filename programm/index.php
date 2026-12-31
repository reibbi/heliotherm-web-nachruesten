<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8, minimum-scale=0.5, user-scalable=yes">
    <title>Heliotherm Control</title>
    <style>
        :root 
        { 
            --bg: #0f172a; --card: #1e293b; --primary: #38bdf8; --text: #f1f5f9; --ok: #22c55e; 
        }
        body 
        { 
            font-family: sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 10px;
            max-width: 1100px;
            margin: auto;
            overflow-x: hidden; 
            transition: padding 1s ease-in-out;
        }
        h2, h3 
        { 
            color: var(--primary);
            margin: 0px 0 5px 0;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            gap: 8px; 
        }
        .icon-gray 
        { 
            filter: grayscale(1);
            opacity: 0.8; 
        }
        .main-layout 
        { 
            display: flex;
            gap: 20px;
            align-items: flex-start;
            margin-top: 10px;
            transition: transform 1s ease-in-out; 
            will-change: transform;
        }
        
        .column-left, .column-right 
        { 
            background: var(--card);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #334155; 
        }
        .column-left 
        { 
            flex: 1.2; 
        }
        .column-right 
        { 
            flex: 0.8;
            position: sticky;
            top: 10px;
        }
        .grid 
        { 
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 15px; 
        }
        .card 
        { 
            background: #334155;
            padding: 10px;
            border-radius: 8px;
            border-left: 3px solid var(--primary);
            text-align: center; 
        }
        .card span 
        { 
            display: block;
            font-size: 0.7em;
            color: #94a3b8;
            margin-bottom: 3px; 
        }
        .card b 
        { 
            font-size: 1em; 
        }
        .card-wide 
        { 
            grid-column: span 2; 
        }
        .status-pill 
        { 
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75em;
            background: #1e293b;
            border: 1px solid #475569; 
        }
        .active 
        { 
            background: var(--ok) !important;
            color: white;
            border-color: var(--ok); 
        }
        .stoerung 
        { 
            background: #dc2626 !important;
            color: white;
            border-color: #dc2626; 
        }
        .control-group 
        { 
            margin-bottom: 12px;
            border-bottom: 1px solid #334155;
            padding-bottom: 8px; 
        }
        label 
        { 
            display: block;
            font-size: 0.8em;
            color: #94a3b8;
            margin-bottom: 4px; 
        }
        input, select, button 
        { 
            width: 100%;
            padding: 5px;
            background: #0f172a;
            color: white;
            border: 1px solid #475569;
            border-radius: 6px;
            font-size: 0.95em;
            box-sizing: border-box; 
        }
        input[type=number] { -moz-appearance: textfield; appearance: textfield; }
        input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        button 
        { 
            background: var(--primary);
            color: #0f172a;
            border: none;
            font-weight: bold;
            margin-top: 5px;
            cursor: pointer; 
        }
        #modusText 
        {
            color: #94a3b8; /* Startfarbe Grau */
            font-weight: bold;
            transition: color 0.2s ease-in-out;
            text-align: center;
        }
        .stepper 
        { 
            display: flex;
            gap: 4px;
            align-items: center;
            justify-content: center; 
        }
        .btn-step 
        { 
            width: 60px;
            height: 38px;
            background: #334155;
            color: white;
            font-size: 1em;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #475569;
            cursor: pointer; 
        }
        details 
        { 
            background: var(--card);
            border-radius: 8px;
            padding: 10px; margin-bottom: 5px;
            border: 1px solid #334155;
            font-size: 0.9em; 
        }
        summary 
        { 
            font-weight: bold;
            color: var(--primary);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            list-style: none; 
        }
        summary::after 
        { 
            content: '▼'; font-size: 0.8em; 
        }
        details[open] summary::after 
        { 
            content: '▲'; 
        }

        .copyright 
        { 
            font-size: 1.1em; 
            opacity: 0.6; 
            margin: 0; 
        }
        .footer 
        { 
            font-size: 0.75em;
            margin-top: 15px;
            color: #94a3b8;
            padding: 8px;
            background: #0f172a;
            border-radius: 6px;
            min-height: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .footer-info
        {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        #info-box 
        { 
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--ok); color: white;
            padding: 20px 40px;
            border-radius: 12px;
            display: none;
            z-index: 1000;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            font-weight: bold;
            font-size: 1.2em;
            text-align: center;
            border: 2px solid rgba(255,255,255,0.2);
            pointer-events: none; 
        }
        /* Anti-Burn-In Overlay */
        #burn-in-cleaner 
        {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            display: none;
            pointer-events: none;
        }
        #burn-in-timer 
        {
            color: #475569;
            font-size: 0.9em;
        }

        @keyframes colorCycle 
        {
            0% { background: #ffffff; }
            25% { background: #ff0000; }
            50% { background: #00ff00; }
            75% { background: #0000ff; }
            100% { background: #ffffff; }
        }

        .cleaning-active 
        {
            display: block !important;
            animation: colorCycle 2s infinite linear;
        }

        @media (max-width: 768px) 
        { 
            .main-layout { flex-direction: column; } 
            .column-right, .column-left { width: 100%; } 
            .grid { grid-template-columns: repeat(2, 1fr); } 
        }
    </style>
</head>
<body>
    <div id="burn-in-cleaner"></div>
    <div id="info-box">✅ Befehl wurde gesendet</div>
    <div class="main-layout" id="shifter">
        <div class="column-left">
            <h2><span class="icon-gray">🌡</span> Live Daten</h2>
            <div class="grid">
                <div class="card"><span>HKR Soll (Raum)</span><b id="val-HKR Soll_Raum">--</b> °C</div>
                <div class="card"><span>Warmwasser</span><b id="val-Temp. Brauchwasser">--</b> °C</div>
                <div class="card"><span>Außen</span><b id="val-Temp. Aussen">--</b> °C</div>
                <div class="card"><span>Vorlauf / Rücklauf</span><b id="val-Temp. Vorlauf">--</b> / <b id="val-Temp. Ruecklauf">--</b> °C</div>
                <div class="card card-wide"><span>Warmwasser Min / Max <small style="color:#94a3b8"><br>(über Loxone werden die Heizzeiten gestellt)</small></span><b id="val-WW Minimaltemp.">--</b> / <b id="val-WW Normaltemp.">--</b> °C</div>
                <div class="card card-wide"><span>Betriebsmodus</span><b id="text-Betriebsart">--</b></div>
                <div class="card"><span>Verdichter</span><div id="stat-Verdichter_Status" class="status-pill">AUS</div></div>
                <div class="card"><span>Heizpumpe</span><div id="stat-Heizkreispumpe" class="status-pill">AUS</div></div>
                <div class="card"><span>WW Pumpe</span><div id="stat-Warmwasservorrang" class="status-pill">AUS</div></div>
                <div class="card"><span>Störung</span><div id="text-Stoerung" class="status-pill">--</div></div>
            </div>
            <details>
                <summary><span><span class="icon-gray">📋</span> Details & Parameter</span></summary>
                <div class="grid" style="margin-top:10px; grid-template-columns: repeat(2, 1fr);">
                    <div class="card"><span>Heizgrenze</span><b id="val-HKR Heizgrenze">--</b> °C</div>
                    <div class="card"><span>Aufheiztemp.</span>+<b id="val-HKR Aufheiztemp. (K)">--</b> °C</div>
                    <div class="card"><span>Absenktemp.</span><b id="val-HKR Absenktemp. (K)">--</b> °C</div>
                    <div class="card"><span>Verdichter Ges.</span><b id="val-BSZ Verdichter Betriebsst. ges">--</b> h</div>
                </div>
            </details>
        </div>
        <div class="column-right">
            <h3><span class="icon-gray">⚡</span> Befehle</h3>
            <form action="commands.php" method="GET" target="dummyframe" id="cmdForm">
                <div class="control-group">
                    <label>Betriebsmodus</label>
                    <div class="stepper">
                        <button type="button" class="btn-step" onclick="stepModus(-1)">◀</button>
                        <input type="text" id="modusText" readonly value="-- Keine Änderung --">
                        <input type="hidden" name="modus" id="modusVal" value="">
                        <button type="button" class="btn-step" onclick="stepModus(1)">▶</button>
                    </div>
                </div>
                <div style="display: flex; gap: 8px; margin-bottom:10px;">
                    <div style="flex: 1;"><label>Heizkreis Soll</label><div class="stepper"><button type="button" class="btn-step" onclick="stepVal('hkrsoll',-1,'HKR Soll_Raum')">-</button><input type="number" step="any" min="10" max="25" id="hkrsoll" name="hkrsoll" placeholder="--" style="text-align: center;"><button type="button" class="btn-step" onclick="stepVal('hkrsoll',1,'HKR Soll_Raum')">+</button></div></div>
                    <div style="flex: 1;"><label>Warmwasser Min</label><div class="stepper"><button type="button" class="btn-step" onclick="stepVal('wwmin',-1,'WW Minimaltemp.')">-</button><input type="number" step="any" min="5" max="45" id="wwmin" name="wwmin" placeholder="--" style="text-align: center;"><button type="button" class="btn-step" onclick="stepVal('wwmin',1,'WW Minimaltemp.')">+</button></div></div>
                    <div style="flex: 1;"><label>Warmwasser Max</label><div class="stepper"><button type="button" class="btn-step" onclick="stepVal('wwmax',-1,'WW Normaltemp.')">-</button><input type="number" step="any" min="10" max="75" id="wwmax" name="wwmax" placeholder="--" style="text-align: center;"><button type="button" class="btn-step" onclick="stepVal('wwmax',1,'WW Normaltemp.')">+</button></div></div>
                </div>
                <button type="submit" style="height: 35px; font-size: 1.1em;">Senden</button>
            </form>
            <div class="footer">
                <div class="footer-info">
                    <div id="burn-in-timer">Burn in Protection Start in: --:--</div>
                    <div id="last-update-time">Lade...</div>
                </div>
                <div class="copyright">&copy; reibbi</div>
            </div>
        </div>
    </div>
    <iframe name="dummyframe" style="display:none;"></iframe>
    <script>
        const modusNamen = { 0: "Wärmepumpe Aus", 1: "Automatik", 2: "Kühlbetrieb", 3: "Sommerbetrieb", 4: "Dauerbetrieb", 5: "Absenkbetrieb", 6: "Urlaub", 7: "Partymodus" };
        const modusKeys = [null, 0, 1, 2, 3, 4, 5, 6, 7];
        let currentModusIdx = 0;
        
        function stepModus(dir) 
        {
            currentModusIdx = (currentModusIdx + dir + modusKeys.length) % modusKeys.length;
            const val = modusKeys[currentModusIdx];
            const inputEl = document.getElementById('modusText');
            const hiddenEl = document.getElementById('modusVal');

            hiddenEl.value = val === null ? "" : val;
            inputEl.value = val === null ? "-- Keine Änderung --" : modusNamen[val];

            // Farbe anpassen: Grau wenn null, Weiß wenn ein Modus gewählt ist
            if (val === null) 
            {
                inputEl.style.color = "#94a3b8";
            }
            else 
            {
                inputEl.style.color = "#ffffff";
            }
        }
        

        function stepVal(id, c, k) 
        { 
            let i = document.getElementById(id); 
            let v = parseFloat(i.value) || parseFloat(document.getElementById('val-' + k).innerText) || 0; 
            i.value = Math.min(parseFloat(i.max), Math.max(parseFloat(i.min), v + c)); 
        }
        
        function updateData() 
        {
            fetch('live_data.json?' + new Date().getTime()).then(res => res.json()).then(data => 
            {
                for (let key in data) 
                {
                    let val = data[key]; if (val === undefined || val === null) continue;
                    let txtEl = document.getElementById('val-' + key); if (txtEl) txtEl.innerText = val;
                    if (key === "Betriebsart") document.getElementById('text-Betriebsart').innerText = modusNamen[val] || val;
                    if (key === "Stoerung")
                    {
                        const stoerEl = document.getElementById('text-Stoerung');
                        const aktiv = parseFloat(val) > 0;
                        stoerEl.innerText = aktiv ? "STÖRUNG" : "KEINE";
                        stoerEl.classList.toggle('stoerung', aktiv);
                    }
                    let statEl = document.getElementById('stat-' + key);
                    if (statEl) 
                    { 
                        if (parseFloat(val) > 0) 
                        { 
                            statEl.innerText = "AKTIV"; statEl.classList.add('active'); 
                        } 
                        else 
                        { 
                            statEl.innerText = "AUS"; statEl.classList.remove('active'); 
                        } 
                    }
                }

                if (data.letzte_aktualisierung) 
                {
                    const heliothermBase = new Date(Date.UTC(2009, 0, 1, 0, 0, 0)).getTime() / 1000;
                    const dateObj = new Date((data.letzte_aktualisierung + heliothermBase) * 1000);
                    document.getElementById('last-update-time').innerText = dateObj.toLocaleString('de-DE', 
                        { 
                            timeZone: 'UTC', 
                            day: '2-digit', 
                            month: '2-digit', 
                            year: 'numeric', 
                            hour: '2-digit', 
                            minute: '2-digit' 
                        });
                }
            }).catch(e => console.log("Fehler beim Laden"));
        }

        function pixelShift() 
        {
            const layout = document.getElementById('shifter');
            const shiftX = Math.floor(Math.random() * 11) - 5; 
            const shiftY = Math.floor(Math.random() * 11) - 5; 
            layout.style.transform = `translate(${shiftX}px, ${shiftY}px)`;
        }
        
        let initTime = 3600; //Zeit in Sekunden bis Burn In Protection startet (Farbwechsel)
        let burninruntime = 30; //Zeit des BurninLaufs in s
        let timeLeft = initTime;
        function updateBurnInTimer() 
        {
            const timerEl = document.getElementById('burn-in-timer');

            if (timeLeft <= 0) 
            {
                runBurnInProtection();
                timeLeft = initTime+burninruntime;
            }

            let mins = Math.floor(timeLeft / 60);
            let secs = timeLeft % 60;
            timerEl.innerText = `Burn in Protection Start in: ${mins}:${secs < 10 ? '0' : ''}${secs}`;
            timeLeft--;
        }

        function runBurnInProtection() 
        {
            const cleaner = document.getElementById('burn-in-cleaner');
            if (cleaner)
            {
                cleaner.classList.add('cleaning-active');
                setTimeout(() => 
                {
                    cleaner.classList.remove('cleaning-active');
                }, (burninruntime*1000)); 
            }
        }

        // Intervalle
        setInterval(updateData, 5000);
        setInterval(pixelShift, 60000); //Pixel shift alle 60Sekunden
        setInterval(updateBurnInTimer, 1000); //Burn in Protection Timer Start  (Zeit wird über initTime Var gesetzt)

        updateData();

        document.getElementById('cmdForm').onsubmit = function() 
        { 
            const info = document.getElementById('info-box'); info.style.display = 'block';
            setTimeout(() => 
            { 
                info.style.display = 'none'; 
                this.reset(); 
                currentModusIdx = 0; 
                document.getElementById('modusVal').value = ""; 

                const txtEl = document.getElementById('modusText');
                txtEl.value = "-- Keine Änderung --"; 
                txtEl.style.color = "#94a3b8"; // Wieder auf Grau setzen
            }, 2500);
            
        };
    </script>
</body>
</html>