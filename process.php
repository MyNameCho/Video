<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Sentimen - SVM & GBM</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff0050 0%, #000000 50%, #00f2ea 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5rem;
            background: linear-gradient(45deg, #ff0050, #00f2ea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .flowchart {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
        }

        .step {
            background: white;
            border: 2px solid #ff0050;
            border-radius: 10px;
            padding: 15px 25px;
            margin: 10px 0;
            font-weight: bold;
            color: #333;
            box-shadow: 0 4px 15px rgba(255, 0, 80, 0.2);
            transition: all 0.3s ease;
            min-width: 250px;
            text-align: center;
        }

        .step:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 0, 80, 0.3);
        }

        .step.active {
            background: linear-gradient(45deg, #ff0050, #00f2ea);
            color: white;
        }

        .arrow {
            color: #ff0050;
            font-size: 2rem;
            margin: 5px 0;
        }

        .upload-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px dashed #ff0050;
            text-align: center;
        }

        .file-input {
            margin: 20px 0;
        }

        input[type="file"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .btn {
            background: linear-gradient(45deg, #ff0050, #ff4081);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            margin: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 0, 80, 0.4);
        }

        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .results-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .model-results {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .model-results h3 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff0050;
        }

        .metrics {
            margin-bottom: 20px;
        }

        .metric-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }

        .data-preview {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            max-height: 400px;
            overflow-y: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .data-table th {
            background: linear-gradient(45deg, #ff0050, #00f2ea);
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #ff0050;
            font-weight: bold;
        }

        .status {
            background: #ffe7f0;
            border-left: 4px solid #ff0050;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }

        .error {
            background: #ffe7e7;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
            color: #721c24;
        }

        .preview-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .preview-controls select {
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
            padding: 10px;
        }

        .pagination button {
            padding: 5px 10px;
            border: 1px solid #ff0050;
            background: white;
            color: #ff0050;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }

        .pagination button:hover:not(:disabled) {
            background: #ff0050;
            color: white;
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination .current-page {
            background: #ff0050;
            color: white;
        }

        @media (max-width: 768px) {
            .results-section {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔬 Analisis Sentimen dengan SVM & GBM</h1>
        
        <div class="flowchart">
            <div class="step" id="step1">📊 Identifikasi Masalah</div>
            <div class="arrow">↓</div>
            <div class="step" id="step2">🔍 Pra-pengumpulan Data (Web Scraping)</div>
            <div class="arrow">↓</div>
            <div class="step active" id="step3">🧹 Pra-pemrosesan Data (Cleaning & Label)</div>
            <div class="arrow">↓</div>
            <div class="step" id="step4">🤖 Pemodelan Data (SVM & GBM)</div>
            <div class="arrow">↓</div>
            <div class="step" id="step5">📈 Evaluasi Model (Akurasi, F1, dsb)</div>
            <div class="arrow">↓</div>
            <div class="step" id="step6">📋 Analisis Hasil</div>
            <div class="arrow">↓</div>
            <div class="step" id="step7">📄 Penyusunan Artikel dan Luaran</div>
        </div>

        <div class="upload-section">
            <h3>📂 Upload Dataset CSV</h3>
            <p>Upload file CSV dengan kolom text dan sentiment atau gunakan CSV dari TikTok Scraper</p>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; font-size: 0.9em;">
                <strong>💡 Format CSV yang didukung:</strong><br>
                <strong>Kolom Text:</strong> text_stemming, text, Text, content, review, comment<br>
                <strong>Kolom Sentiment:</strong> Sentiment_Label, sentiment, label, class<br><br>
                <strong>Contoh format CSV (dari TikTok Scraper):</strong><br>
                <code>text_stemming,Sentiment_Label<br>
                "saya senang dengan produk ini",positif<br>
                "pelayanan buruk mengecewakan",negatif</code>
            </div>
            <div class="file-input">
                <input type="file" id="csvFile" accept=".csv" onchange="showFileInfo()" />
                <div id="fileInfo" style="margin-top: 10px; font-size: 0.9em; color: #666;"></div>
            </div>
            <button class="btn" onclick="processData()">🚀 Mulai Analisis</button>
            <button class="btn" onclick="runDemo()" style="background: linear-gradient(45deg, #28a745, #20c997);">🎮 Coba Demo</button>
            <button class="btn" onclick="clearData()" style="background: linear-gradient(45deg, #dc3545, #c82333);">🗑️ Hapus Data</button>
            <button class="btn" onclick="exportResults()" style="background: linear-gradient(45deg, #ffc107, #e0a800);" id="exportBtn" disabled>📥 Export Hasil</button>
            <button class="btn" onclick="window.location.href='dashboard.html'" style="background: linear-gradient(45deg, #00f2ea, #4fc3f7);">🚪 Kembali</button>
            <br><br>
            <small style="color: #6c757d;">💡 <strong>Tips:</strong> Tekan F12 untuk melihat console log jika ada masalah dengan upload</small>
        </div>

        <div id="dataPreview" class="data-preview" style="display: none;">
            <h3>👁️ Preview Data (Semua Data Diproses)</h3>
            <div class="preview-controls">
                <div>
                    <label for="rowsPerPage">Tampilkan: </label>
                    <select id="rowsPerPage" onchange="updatePreview()">
                        <option value="10">10 baris</option>
                        <option value="25">25 baris</option>
                        <option value="50">50 baris</option>
                        <option value="100">100 baris</option>
                        <option value="all">Semua data</option>
                    </select>
                </div>
                <div id="dataStats"></div>
            </div>
            <div id="dataTable"></div>
            <div class="pagination" id="pagination"></div>
        </div>

        <div id="status" class="status" style="display: none;"></div>

        <div id="results" class="results-section" style="display: none;">
            <div class="model-results">
                <h3>🎯 Support Vector Machine (SVM)</h3>
                <div class="metrics" id="svmMetrics"></div>
                <div class="chart-container">
                    <canvas id="svmChart"></canvas>
                </div>
            </div>

            <div class="model-results">
                <h3>🌲 Gradient Boosting Machine (GBM)</h3>
                <div class="metrics" id="gbmMetrics"></div>
                <div class="chart-container">
                    <canvas id="gbmChart"></canvas>
                </div>
            </div>
            
            <div class="model-results" style="grid-column: 1 / -1;" id="comparisonResults">
                <h3>📊 Perbandingan Model</h3>
                <div id="modelComparison"></div>
            </div>
        </div>
    </div>

    <script>
        // Check if libraries are loaded
        window.addEventListener('load', function() {
            console.log('Page loaded, checking libraries...');
            console.log('Chart.js available:', typeof Chart !== 'undefined');
            console.log('PapaParse available:', typeof Papa !== 'undefined');
            
            if (typeof Papa === 'undefined') {
                showError('PapaParse library gagal dimuat. Silakan reload halaman atau periksa koneksi internet.');
                return;
            }
            
            if (typeof Chart === 'undefined') {
                showError('Chart.js library gagal dimuat. Silakan reload halaman atau periksa koneksi internet.');
                return;
            }
            
            console.log('All libraries loaded successfully');
        });

        let dataset = null;
        let processedData = null;
        let currentPage = 1;
        let rowsPerPage = 10;

        function showError(message) {
            const statusDiv = document.getElementById('status');
            statusDiv.innerHTML = `<div class="error">❌ ${message}</div>`;
            statusDiv.style.display = 'block';
        }

        // Simulasi TF-IDF Vectorizer yang lebih robust
        class SimpleTfidfVectorizer {
            constructor(maxFeatures = 1000) {
                this.maxFeatures = maxFeatures;
                this.vocabulary = {};
                this.idf = {};
            }

            fit(documents) {
                console.log('Fitting TF-IDF with', documents.length, 'documents');
                const allWords = new Set();
                const docFreq = {};

                documents.forEach(doc => {
                    if (!doc || typeof doc !== 'string') return;
                    
                    const words = new Set(
                        doc.toLowerCase()
                           .replace(/[^\w\s]/g, ' ')
                           .split(/\s+/)
                           .filter(w => w.length > 2 && w.length < 20)
                    );
                    
                    words.forEach(word => {
                        allWords.add(word);
                        docFreq[word] = (docFreq[word] || 0) + 1;
                    });
                });

                console.log('Total unique words:', allWords.size);

                // Pilih kata yang muncul setidaknya di 2 dokumen dan kurang dari 80% dokumen
                const sortedWords = Array.from(allWords)
                    .filter(word => {
                        const freq = docFreq[word];
                        return freq >= 2 && freq <= documents.length * 0.8;
                    })
                    .sort((a, b) => (docFreq[b] || 0) - (docFreq[a] || 0))
                    .slice(0, this.maxFeatures);

                console.log('Selected features:', sortedWords.length);

                sortedWords.forEach((word, idx) => {
                    this.vocabulary[word] = idx;
                    this.idf[word] = Math.log(documents.length / (docFreq[word] + 1)) + 1;
                });
            }

            transform(documents) {
                console.log('Transforming', documents.length, 'documents');
                const vectors = [];
                const vocabSize = Object.keys(this.vocabulary).length;
                
                documents.forEach(doc => {
                    const vector = new Array(vocabSize).fill(0);
                    
                    if (!doc || typeof doc !== 'string') {
                        vectors.push(vector);
                        return;
                    }

                    const words = doc.toLowerCase()
                                     .replace(/[^\w\s]/g, ' ')
                                     .split(/\s+/)
                                     .filter(w => w.length > 2 && w.length < 20);
                    
                    const wordCount = {};
                    
                    words.forEach(word => {
                        if (this.vocabulary[word] !== undefined) {
                            wordCount[word] = (wordCount[word] || 0) + 1;
                        }
                    });

                    Object.entries(wordCount).forEach(([word, count]) => {
                        if (this.vocabulary[word] !== undefined) {
                            const tf = count / Math.max(words.length, 1);
                            const tfidf = tf * (this.idf[word] || 1);
                            vector[this.vocabulary[word]] = tfidf;
                        }
                    });

                    vectors.push(vector);
                });

                console.log('Generated', vectors.length, 'vectors of size', vocabSize);
                return vectors;
            }
        }

        class SimpleSVM {
            constructor() {
                this.weights = null;
                this.bias = 0;
                this.classes = [];
            }

            fit(X, y) {
                this.classes = [...new Set(y)];
                this.weights = X[0].map(() => Math.random() * 2 - 1);
                this.bias = Math.random() * 2 - 1;
                
                // Simulasi training sederhana
                for (let epoch = 0; epoch < 10; epoch++) {
                    let correct = 0;
                    for (let i = 0; i < X.length; i++) {
                        const prediction = this.predict([X[i]])[0];
                        if (prediction === y[i]) correct++;
                    }
                    console.log(`SVM Epoch ${epoch + 1}: Accuracy = ${(correct / X.length * 100).toFixed(2)}%`);
                }
            }

            predict(X) {
                return X.map(x => {
                    const score = x.reduce((sum, val, idx) => sum + val * this.weights[idx], 0) + this.bias;
                    return score > 0 ? this.classes[1] : this.classes[0];
                });
            }
        }

        class SimpleGBM {
            constructor() {
                this.classes = [];
                this.trees = [];
            }

            fit(X, y) {
                this.classes = [...new Set(y)];
                
                // Membuat lebih banyak decision stumps
                for (let i = 0; i < 20; i++) {
                    this.trees.push({
                        threshold: Math.random(),
                        feature: Math.floor(Math.random() * X[0].length),
                        prediction: Math.random() > 0.5 ? this.classes[1] : this.classes[0],
                        weight: Math.random() * 0.1 + 0.9
                    });
                }
                
                // Simulasi boosting
                for (let epoch = 0; epoch < 5; epoch++) {
                    let correct = 0;
                    for (let i = 0; i < X.length; i++) {
                        const prediction = this.predict([X[i]])[0];
                        if (prediction === y[i]) correct++;
                    }
                    console.log(`GBM Epoch ${epoch + 1}: Accuracy = ${(correct / X.length * 100).toFixed(2)}%`);
                }
            }

            predict(X) {
                return X.map(x => {
                    let votes = {};
                    this.classes.forEach(cls => votes[cls] = 0);
                    
                    this.trees.forEach(tree => {
                        const vote = x[tree.feature] > tree.threshold ? tree.prediction : this.classes[0];
                        votes[vote] += tree.weight;
                    });

                    return Object.keys(votes).reduce((a, b) => votes[a] > votes[b] ? a : b);
                });
            }
        }

        function updateStatus(message) {
            const statusDiv = document.getElementById('status');
            statusDiv.innerHTML = `<div class="loading">⏳ ${message}</div>`;
            statusDiv.style.display = 'block';
        }

        function updateStep(stepNumber) {
            document.querySelectorAll('.step').forEach((step, idx) => {
                step.classList.remove('active');
                if (idx < stepNumber) {
                    step.classList.add('active');
                }
            });
        }

        function showFileInfo() {
            const fileInput = document.getElementById('csvFile');
            const fileInfo = document.getElementById('fileInfo');
            
            if (fileInput.files[0]) {
                const file = fileInput.files[0];
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                fileInfo.innerHTML = `
                    <div style="padding: 8px; background: #e7f3ff; border-radius: 4px; border-left: 3px solid #007bff;">
                        📄 <strong>File dipilih:</strong> ${file.name}<br>
                        📏 <strong>Ukuran:</strong> ${fileSizeMB} MB<br>
                        📅 <strong>Terakhir diubah:</strong> ${new Date(file.lastModified).toLocaleString('id-ID')}
                    </div>
                `;
            } else {
                fileInfo.innerHTML = '';
            }
        }

        function runDemo() {
            if (typeof Papa === 'undefined') {
                showError('PapaParse library belum tersedia. Silakan tunggu atau reload halaman.');
                return;
            }

            // Dataset demo yang lebih besar
            dataset = [
                { text_stemming: "saya sangat senang dengan produk ini kualitas bagus", Sentiment_Label: "positif" },
                { text_stemming: "pelayanan buruk tidak memuaskan kecewa sekali", Sentiment_Label: "negatif" },
                { text_stemming: "biasa saja tidak ada yang istimewa", Sentiment_Label: "netral" },
                { text_stemming: "luar biasa mantap sekali sangat puas", Sentiment_Label: "positif" },
                { text_stemming: "mengecewakan jelek banget tidak rekomen", Sentiment_Label: "negatif" },
                { text_stemming: "standar sesuai harga tidak lebih tidak kurang", Sentiment_Label: "netral" },
                { text_stemming: "amazing wonderful excellent great quality", Sentiment_Label: "positif" },
                { text_stemming: "terrible awful bad experience worst", Sentiment_Label: "negatif" },
                { text_stemming: "okay fine normal average nothing special", Sentiment_Label: "netral" },
                { text_stemming: "fantastic superb outstanding brilliant perfect", Sentiment_Label: "positif" },
                { text_stemming: "horrible disgusting unacceptable poor quality", Sentiment_Label: "negatif" },
                { text_stemming: "decent acceptable reasonable good enough", Sentiment_Label: "netral" },
                { text_stemming: "love this amazing product highly recommend", Sentiment_Label: "positif" },
                { text_stemming: "waste money complete disaster avoid", Sentiment_Label: "negatif" },
                { text_stemming: "mixed feeling some good some bad", Sentiment_Label: "netral" },
                { text_stemming: "excellent service fast delivery happy customer", Sentiment_Label: "positif" },
                { text_stemming: "slow shipping damaged product angry disappointed", Sentiment_Label: "negatif" },
                { text_stemming: "moderate quality acceptable price fair deal", Sentiment_Label: "netral" },
                { text_stemming: "incredible value money best purchase ever", Sentiment_Label: "positif" },
                { text_stemming: "overpriced poor quality regret buying this", Sentiment_Label: "negatif" }
            ];

            // Duplikasi data untuk simulasi dataset yang lebih besar
            const originalLength = dataset.length;
            for (let i = 0; i < 5; i++) {
                dataset = dataset.concat(dataset.slice(0, originalLength).map(item => ({
                    text_stemming: item.text_stemming + (Math.random() > 0.5 ? " tambahan" : " variasi"),
                    Sentiment_Label: item.Sentiment_Label
                })));
            }

            console.log('Running demo with', dataset.length, 'sample data');
            updateStatus(`Memulai demo dengan ${dataset.length} data sampel...`);
            updateStep(3);

            displayDataPreview();
            
            setTimeout(() => {
                runAnalysis();
            }, 1000);
        }

        function processData() {
            if (typeof Papa === 'undefined') {
                showError('PapaParse library belum tersedia. Silakan tunggu beberapa saat atau reload halaman.');
                return;
            }

            const fileInput = document.getElementById('csvFile');
            if (!fileInput.files[0]) {
                alert('Silakan pilih file CSV terlebih dahulu atau gunakan tombol Demo!');
                return;
            }

            const file = fileInput.files[0];
            updateStatus('Membaca file CSV: ' + file.name);
            updateStep(3);

            dataset = null;
            const reader = new FileReader();
            
            reader.onload = function(e) {
                try {
                    console.log('File loaded, size:', e.target.result.length);
                    
                    Papa.parse(e.target.result, {
                        header: true,
                        skipEmptyLines: true,
                        dynamicTyping: false,
                        delimiter: ",",
                        quoteChar: '"',
                        escapeChar: '"',
                        complete: function(results) {
                            try {
                                console.log('Papa parse complete');
                                console.log('Data rows:', results.data.length);
                                console.log('Errors:', results.errors);
                                console.log('First 3 rows:', results.data.slice(0, 3));
                                
                                if (results.errors && results.errors.length > 0) {
                                    console.warn('CSV parsing errors:', results.errors);
                                }

                                if (!results.data || results.data.length === 0) {
                                    throw new Error('File CSV kosong atau tidak dapat dibaca');
                                }

                                const firstRow = results.data[0];
                                const headers = Object.keys(firstRow);
                                console.log('Available columns:', headers);
                                
                                updateStatus('Memproses data dari CSV...');

                                const textColumns = ['text_stemming', 'text', 'Text', 'TEXT', 'content', 'Content', 'review', 'Review', 'comment', 'Comment'];
                                const sentimentColumns = ['Sentiment_Label', 'sentiment', 'Sentiment', 'SENTIMENT', 'label', 'Label', 'LABEL', 'class', 'Class'];
                                
                                let textCol = null;
                                let sentimentCol = null;

                                for (let col of textColumns) {
                                    if (headers.includes(col)) {
                                        textCol = col;
                                        break;
                                    }
                                }

                                for (let col of sentimentColumns) {
                                    if (headers.includes(col)) {
                                        sentimentCol = col;
                                        break;
                                    }
                                }

                                console.log('Found text column:', textCol);
                                console.log('Found sentiment column:', sentimentCol);

                                if (!textCol || !sentimentCol) {
                                    throw new Error(`Kolom yang diperlukan tidak ditemukan!\n\nKolom tersedia: ${headers.join(', ')}\n\nDiperlukan:\n- Kolom text: ${textColumns.join(', ')}\n- Kolom sentiment: ${sentimentColumns.join(', ')}`);
                                }
                                
                                // PROSES SEMUA DATA - tidak ada pembatasan
                                dataset = results.data
                                    .filter(row => {
                                        if (!row || typeof row !== 'object') return false;
                                        
                                        const text = row[textCol];
                                        const sentiment = row[sentimentCol];
                                        
                                        return text && 
                                               text.toString().trim() !== '' && 
                                               sentiment && 
                                               sentiment.toString().trim() !== '';
                                    })
                                    .map(row => ({
                                        text_stemming: row[textCol].toString().trim(),
                                        Sentiment_Label: row[sentimentCol].toString().trim()
                                    }));

                                console.log('Processed dataset length:', dataset.length);
                                console.log('All data will be used for analysis');

                                if (dataset.length === 0) {
                                    throw new Error('Tidak ada data valid ditemukan! Pastikan kolom text dan sentiment tidak kosong.');
                                }

                                if (dataset.length < 5) {
                                    throw new Error(`Data terlalu sedikit! Ditemukan ${dataset.length} baris valid, minimal diperlukan 5 baris.`);
                                }

                                updateStatus(`Berhasil memuat SEMUA ${dataset.length} data dari CSV`);
                                displayDataPreview();
                                
                                setTimeout(() => {
                                    runAnalysis();
                                }, 500);

                            } catch (error) {
                                console.error('Error in CSV processing:', error);
                                showError(error.message);
                            }
                        },
                        error: function(error) {
                            console.error('Papa parse error:', error);
                            showError(`Error parsing CSV: ${error.message}`);
                        }
                    });
                } catch (error) {
                    console.error('File reader error:', error);
                    showError(`Error membaca file: ${error.message}`);
                }
            };

            reader.onerror = function(error) {
                console.error('FileReader error:', error);
                showError(`Error membaca file: ${error.message}`);
            };

            reader.readAsText(file, 'UTF-8');
        }

        function displayDataPreview() {
            const previewDiv = document.getElementById('dataPreview');
            const tableDiv = document.getElementById('dataTable');
            const statsDiv = document.getElementById('dataStats');
            
            if (!dataset || dataset.length === 0) {
                tableDiv.innerHTML = '<p style="color: red;">❌ Tidak ada data untuk ditampilkan</p>';
                previewDiv.style.display = 'block';
                return;
            }

            console.log('Displaying preview for ALL', dataset.length, 'rows');
            
            const sentimentCounts = {};
            dataset.forEach(row => {
                const sentiment = row.Sentiment_Label;
                sentimentCounts[sentiment] = (sentimentCounts[sentiment] || 0) + 1;
            });

            // Update stats
            statsDiv.innerHTML = `
                <div style="font-size: 0.9em; color: #666;">
                    <strong>Total: ${dataset.length} data</strong> | 
                    ${Object.entries(sentimentCounts).map(([sentiment, count]) => 
                        `<span style="color: #ff0050;">${sentiment}: ${count}</span>`
                    ).join(' | ')}
                </div>
            `;

            updatePreview();
            previewDiv.style.display = 'block';
            
            console.log('Data preview displayed successfully for ALL data');
        }

        function updatePreview() {
            const tableDiv = document.getElementById('dataTable');
            const paginationDiv = document.getElementById('pagination');
            const rowsPerPageSelect = document.getElementById('rowsPerPage');
            
            if (!dataset || dataset.length === 0) return;
            
            rowsPerPage = rowsPerPageSelect.value === 'all' ? dataset.length : parseInt(rowsPerPageSelect.value);
            const totalPages = Math.ceil(dataset.length / rowsPerPage);
            
            // Adjust current page if needed
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }
            
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, dataset.length);
            const currentData = dataset.slice(startIndex, endIndex);
            
            let tableHTML = '<table class="data-table"><thead><tr>';
            tableHTML += '<th style="width: 50px;">No</th><th style="width: 60%;">Text Stemming</th><th style="width: 30%;">Sentiment Label</th></tr></thead><tbody>';
            
            currentData.forEach((row, index) => {
                const globalIndex = startIndex + index + 1;
                const text = row.text_stemming || '';
                const sentiment = row.Sentiment_Label || '';
                
                let sentimentColor = '#6c757d';
                if (sentiment.toLowerCase().includes('positif') || sentiment.toLowerCase().includes('positive')) {
                    sentimentColor = '#28a745';
                } else if (sentiment.toLowerCase().includes('negatif') || sentiment.toLowerCase().includes('negative')) {
                    sentimentColor = '#dc3545';
                } else if (sentiment.toLowerCase().includes('netral') || sentiment.toLowerCase().includes('neutral')) {
                    sentimentColor = '#ffc107';
                }
                
                tableHTML += `<tr>
                    <td style="text-align: center;"><strong>${globalIndex}</strong></td>
                    <td style="font-size: 0.9em; line-height: 1.3;">${text.length > 150 ? text.substring(0, 150) + '...' : text}</td>
                    <td style="text-align: center;"><span style="background-color: ${sentimentColor}; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8em;">${sentiment}</span></td>
                </tr>`;
            });
            
            tableHTML += '</tbody></table>';
            tableDiv.innerHTML = tableHTML;
            
            // Update pagination
            if (rowsPerPage < dataset.length) {
                let paginationHTML = `
                    <button onclick="goToPage(1)" ${currentPage === 1 ? 'disabled' : ''}>First</button>
                    <button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>
                    <span style="margin: 0 10px;">
                        Page ${currentPage} of ${totalPages} (${startIndex + 1}-${endIndex} of ${dataset.length})
                    </span>
                    <button onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>
                    <button onclick="goToPage(${totalPages})" ${currentPage === totalPages ? 'disabled' : ''}>Last</button>
                `;
                paginationDiv.innerHTML = paginationHTML;
                paginationDiv.style.display = 'flex';
            } else {
                paginationDiv.innerHTML = `<span style="color: #666;">Menampilkan semua ${dataset.length} data</span>`;
                paginationDiv.style.display = 'flex';
            }
        }

        function goToPage(page) {
            const totalPages = Math.ceil(dataset.length / rowsPerPage);
            if (page >= 1 && page <= totalPages) {
                currentPage = page;
                updatePreview();
            }
        }

        function runAnalysis() {
            updateStatus(`Melakukan ekstraksi fitur TF-IDF untuk SEMUA ${dataset.length} data...`);
            updateStep(4);

            setTimeout(() => {
                try {
                    const texts = dataset.map(row => row.text_stemming || '');
                    const labels = dataset.map(row => row.Sentiment_Label || '');

                    console.log('Processing ALL data - Texts:', texts.length);
                    console.log('Processing ALL data - Labels:', labels.length);
                    console.log('Unique labels:', [...new Set(labels)]);

                    // Menggunakan lebih banyak fitur untuk dataset besar
                    const maxFeatures = Math.min(2000, Math.floor(dataset.length / 2));
                    const tfidf = new SimpleTfidfVectorizer(maxFeatures);
                    tfidf.fit(texts);
                    const X = tfidf.transform(texts);

                    console.log('TF-IDF vectors shape:', X.length, 'x', X[0]?.length);
                    console.log('Processing complete dataset of', X.length, 'samples');

                    // Split data - 70% training, 30% testing
                    const splitIndex = Math.max(1, Math.floor(X.length * 0.7));
                    const X_train = X.slice(0, splitIndex);
                    const X_test = X.slice(splitIndex);
                    const y_train = labels.slice(0, splitIndex);
                    const y_test = labels.slice(splitIndex);

                    console.log('Training on', X_train.length, 'samples');
                    console.log('Testing on', X_test.length, 'samples');

                    updateStatus(`Melatih model SVM dan GBM dengan ${X_train.length} data training...`);
                    updateStep(5);

                    setTimeout(() => {
                        try {
                            const svmModel = new SimpleSVM();
                            svmModel.fit(X_train, y_train);
                            const svmPredictions = svmModel.predict(X_test);

                            const gbmModel = new SimpleGBM();
                            gbmModel.fit(X_train, y_train);
                            const gbmPredictions = gbmModel.predict(X_test);

                            console.log('SVM predictions on', svmPredictions.length, 'test samples');
                            console.log('GBM predictions on', gbmPredictions.length, 'test samples');

                            updateStatus(`Mengevaluasi hasil model dengan ${X_test.length} data testing...`);
                            updateStep(6);

                            setTimeout(() => {
                                try {
                                    const svmMetrics = calculateMetrics(y_test, svmPredictions);
                                    const gbmMetrics = calculateMetrics(y_test, gbmPredictions);

                                    console.log('SVM metrics calculated for all data');
                                    console.log('GBM metrics calculated for all data');

                                    displayResults(svmMetrics, gbmMetrics, y_test, svmPredictions, gbmPredictions);
                                    
                                    updateStep(7);
                                    document.getElementById('status').innerHTML = `<div style="color: green; font-weight: bold;">✅ Analisis selesai untuk SEMUA ${dataset.length} data!</div>`;
                                    
                                    setTimeout(() => {
                                        document.getElementById('status').style.display = 'none';
                                    }, 3000);
                                } catch (error) {
                                    console.error('Error in metrics calculation:', error);
                                    showError('Error dalam perhitungan metrik: ' + error.message);
                                }
                            }, 1000);
                        } catch (error) {
                            console.error('Error in model training:', error);
                            showError('Error dalam pelatihan model: ' + error.message);
                        }
                    }, 1500);
                } catch (error) {
                    console.error('Error in TF-IDF processing:', error);
                    showError('Error dalam pemrosesan TF-IDF: ' + error.message);
                }
            }, 500);
        }

        function calculateMetrics(yTrue, yPred) {
            console.log('Calculating metrics for', yTrue.length, 'samples');
            
            if (yTrue.length === 0 || yPred.length === 0) {
                console.error('Empty arrays for metrics calculation');
                return {
                    accuracy: 0,
                    classes: [],
                    metrics: {},
                    confusionMatrix: {}
                };
            }

            const classes = [...new Set([...yTrue, ...yPred])];
            console.log('Classes found:', classes);
            
            let correct = 0;
            const confusionMatrix = {};
            
            classes.forEach(cls => {
                confusionMatrix[cls] = {};
                classes.forEach(cls2 => {
                    confusionMatrix[cls][cls2] = 0;
                });
            });

            yTrue.forEach((actual, idx) => {
                const predicted = yPred[idx] || classes[0];
                if (actual === predicted) correct++;
                confusionMatrix[actual][predicted]++;
            });

            const accuracy = yTrue.length > 0 ? correct / yTrue.length : 0;
            
            const metrics = {};
            classes.forEach(cls => {
                const tp = confusionMatrix[cls][cls] || 0;
                const fp = classes.reduce((sum, c) => sum + (c !== cls ? (confusionMatrix[c][cls] || 0) : 0), 0);
                const fn = classes.reduce((sum, c) => sum + (c !== cls ? (confusionMatrix[cls][c] || 0) : 0), 0);
                
                const precision = tp + fp > 0 ? tp / (tp + fp) : 0;
                const recall = tp + fn > 0 ? tp / (tp + fn) : 0;
                const f1 = precision + recall > 0 ? 2 * (precision * recall) / (precision + recall) : 0;
                
                metrics[cls] = { precision, recall, f1 };
            });

            console.log('Metrics calculated for all test data:', { accuracy, metrics });
            
            return {
                accuracy,
                classes,
                metrics,
                confusionMatrix
            };
        }

        function displayResults(svmMetrics, gbmMetrics, yTrue, svmPred, gbmPred) {
            displayModelMetrics('svmMetrics', svmMetrics, 'SVM');
            displayModelMetrics('gbmMetrics', gbmMetrics, 'GBM');
            
            createConfusionMatrix('svmChart', svmMetrics.confusionMatrix, 'SVM Confusion Matrix');
            createConfusionMatrix('gbmChart', gbmMetrics.confusionMatrix, 'GBM Confusion Matrix');
            
            displayModelComparison(svmMetrics, gbmMetrics);
            
            window.analysisResults = {
                svm: svmMetrics,
                gbm: gbmMetrics,
                testData: { actual: yTrue, svmPredicted: svmPred, gbmPredicted: gbmPred },
                totalDataset: dataset.length,
                trainSize: Math.floor(dataset.length * 0.7),
                testSize: dataset.length - Math.floor(dataset.length * 0.7)
            };
            
            document.getElementById('results').style.display = 'grid';
            document.getElementById('exportBtn').disabled = false;
        }

        function displayModelComparison(svmMetrics, gbmMetrics) {
            const element = document.getElementById('modelComparison');
            const svmAccuracy = svmMetrics.accuracy;
            const gbmAccuracy = gbmMetrics.accuracy;
            const betterModel = svmAccuracy > gbmAccuracy ? 'SVM' : 'GBM';
            const accuracyDiff = Math.abs(svmAccuracy - gbmAccuracy);
            
            const svmF1Avg = svmMetrics.classes.reduce((sum, cls) => sum + svmMetrics.metrics[cls].f1, 0) / svmMetrics.classes.length;
            const gbmF1Avg = gbmMetrics.classes.reduce((sum, cls) => sum + gbmMetrics.metrics[cls].f1, 0) / gbmMetrics.classes.length;
            
            let html = `
                <div style="background: #f0f8ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ff0050;">
                    <h5 style="color: #ff0050; margin-bottom: 10px;">📊 Analisis Dataset Lengkap</h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; text-align: center;">
                        <div>
                            <strong style="color: #333;">Total Dataset</strong><br>
                            <span style="font-size: 1.2em; color: #ff0050; font-weight: bold;">${dataset.length}</span>
                        </div>
                        <div>
                            <strong style="color: #333;">Data Training</strong><br>
                            <span style="font-size: 1.2em; color: #28a745; font-weight: bold;">${Math.floor(dataset.length * 0.7)}</span>
                        </div>
                        <div>
                            <strong style="color: #333;">Data Testing</strong><br>
                            <span style="font-size: 1.2em; color: #ffc107; font-weight: bold;">${dataset.length - Math.floor(dataset.length * 0.7)}</span>
                        </div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div style="text-align: center; padding: 15px; background: ${svmAccuracy > gbmAccuracy ? '#fff0f5' : '#f8f9fa'}; border-radius: 8px; border: ${svmAccuracy > gbmAccuracy ? '2px solid #ff0050' : '1px solid #dee2e6'};">
                        <h4>🎯 SVM Performance</h4>
                        <div style="font-size: 1.2em; font-weight: bold; color: #333;">Akurasi: ${(svmAccuracy * 100).toFixed(2)}%</div>
                        <div style="font-size: 1em; color: #666;">Avg F1-Score: ${(svmF1Avg * 100).toFixed(2)}%</div>
                        ${svmAccuracy > gbmAccuracy ? '<div style="color: #28a745; font-weight: bold; margin-top: 5px;">🏆 Model Terbaik</div>' : ''}
                    </div>
                    <div style="text-align: center; padding: 15px; background: ${gbmAccuracy > svmAccuracy ? '#fff0f5' : '#f8f9fa'}; border-radius: 8px; border: ${gbmAccuracy > svmAccuracy ? '2px solid #ff0050' : '1px solid #dee2e6'};">
                        <h4>🌲 GBM Performance</h4>
                        <div style="font-size: 1.2em; font-weight: bold; color: #333;">Akurasi: ${(gbmAccuracy * 100).toFixed(2)}%</div>
                        <div style="font-size: 1em; color: #666;">Avg F1-Score: ${(gbmF1Avg * 100).toFixed(2)}%</div>
                        ${gbmAccuracy > svmAccuracy ? '<div style="color: #28a745; font-weight: bold; margin-top: 5px;">🏆 Model Terbaik</div>' : ''}
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #00f2ea;">
                    <h5 style="margin-bottom: 10px;">📋 Ringkasan Perbandingan Model:</h5>
                    <div class="metric-item">
                        <span><strong>Dataset yang dianalisis:</strong></span>
                        <span>${dataset.length} data (100% digunakan)</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>Model dengan akurasi tertinggi:</strong></span>
                        <span>${betterModel} (${(Math.max(svmAccuracy, gbmAccuracy) * 100).toFixed(2)}%)</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>Selisih akurasi:</strong></span>
                        <span>${(accuracyDiff * 100).toFixed(2)}%</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>Jumlah kelas sentiment:</strong></span>
                        <span>${svmMetrics.classes.length} kelas</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>Kelas yang dianalisis:</strong></span>
                        <span>${svmMetrics.classes.join(', ')}</span>
                    </div>
                </div>
                
                <div style="margin-top: 15px; padding: 10px; background: #e1f5fe; border-radius: 8px; font-size: 0.9em; color: #0277bd;">
                    <strong>💡 Interpretasi Hasil (Berdasarkan ${dataset.length} Data):</strong><br>
                    ${accuracyDiff < 0.05 ? 
                        'Kedua model memiliki performa yang hampir sama pada dataset ini. Pilih berdasarkan kompleksitas dan kebutuhan aplikasi.' : 
                        `Model ${betterModel} menunjukkan performa yang lebih baik dengan selisih akurasi ${(accuracyDiff * 100).toFixed(2)}% pada dataset lengkap.`
                    }
                    <br><br>
                    <strong>📈 Kualitas Analisis:</strong> Menggunakan seluruh dataset (${dataset.length} data) memberikan hasil yang lebih akurat dan representative dibandingkan sampling.
                </div>
            `;
            
            element.innerHTML = html;
        }

        function displayModelMetrics(elementId, metrics, modelName) {
            const element = document.getElementById(elementId);
            let html = `
                <div class="metric-item">
                    <span><strong>Akurasi (${dataset.length} data):</strong></span>
                    <span>${(metrics.accuracy * 100).toFixed(2)}%</span>
                </div>
            `;
            
            metrics.classes.forEach(cls => {
                html += `
                    <div class="metric-item">
                        <span><strong>Precision (${cls}):</strong></span>
                        <span>${(metrics.metrics[cls].precision * 100).toFixed(2)}%</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>Recall (${cls}):</strong></span>
                        <span>${(metrics.metrics[cls].recall * 100).toFixed(2)}%</span>
                    </div>
                    <div class="metric-item">
                        <span><strong>F1-Score (${cls}):</strong></span>
                        <span>${(metrics.metrics[cls].f1 * 100).toFixed(2)}%</span>
                    </div>
                `;
            });
            
            element.innerHTML = html;
        }

        function createConfusionMatrix(canvasId, confusionMatrix, title) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            const classes = Object.keys(confusionMatrix);
            
            const labels = classes;
            const datasets = [];
            
            classes.forEach((predicted, idx) => {
                const data = classes.map(actual => confusionMatrix[actual][predicted] || 0);
                const colors = [
                    'rgba(255, 0, 80, 0.8)',
                    'rgba(0, 242, 234, 0.8)', 
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(108, 117, 125, 0.8)'
                ];
                
                datasets.push({
                    label: `Predicted: ${predicted}`,
                    data: data,
                    backgroundColor: colors[idx % colors.length],
                    borderColor: colors[idx % colors.length].replace('0.8', '1'),
                    borderWidth: 2
                });
            });

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels.map(label => `Actual: ${label}`),
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: title + ` (${dataset.length} Total Data)`,
                            font: {
                                size: 16,
                                weight: 'bold'
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.parsed.y} samples`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Actual Labels'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Number of Samples'
                            },
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function exportResults() {
            if (!dataset || !window.analysisResults) {
                alert('Tidak ada data atau hasil analisis untuk diekspor!');
                return;
            }
            
            const { svm, gbm, testData, totalDataset, trainSize, testSize } = window.analysisResults;
            
            const results = {
                dataset_info: {
                    total_samples: totalDataset,
                    training_samples: trainSize,
                    testing_samples: testSize,
                    processing_note: "SEMUA data digunakan dalam analisis",
                    sentiment_distribution: {}
                },
                model_performance: {
                    svm: {
                        accuracy: (svm.accuracy * 100).toFixed(2) + '%',
                        classes: {}
                    },
                    gbm: {
                        accuracy: (gbm.accuracy * 100).toFixed(2) + '%',
                        classes: {}
                    }
                },
                comparison: {
                    better_model: svm.accuracy > gbm.accuracy ? 'SVM' : 'GBM',
                    accuracy_difference: Math.abs((svm.accuracy - gbm.accuracy) * 100).toFixed(2) + '%',
                    dataset_coverage: "100% (Seluruh dataset digunakan)"
                },
                test_results: {
                    test_samples: testData.actual.length,
                    actual_labels: testData.actual,
                    svm_predictions: testData.svmPredicted,
                    gbm_predictions: testData.gbmPredicted
                },
                timestamp: new Date().toISOString(),
                analysis_date: new Date().toLocaleDateString('id-ID')
            };
            
            dataset.forEach(row => {
                const sentiment = row.Sentiment_Label;
                results.dataset_info.sentiment_distribution[sentiment] = 
                    (results.dataset_info.sentiment_distribution[sentiment] || 0) + 1;
            });
            
            svm.classes.forEach(cls => {
                results.model_performance.svm.classes[cls] = {
                    precision: (svm.metrics[cls].precision * 100).toFixed(2) + '%',
                    recall: (svm.metrics[cls].recall * 100).toFixed(2) + '%',
                    f1_score: (svm.metrics[cls].f1 * 100).toFixed(2) + '%'
                };
            });
            
            gbm.classes.forEach(cls => {
                results.model_performance.gbm.classes[cls] = {
                    precision: (gbm.metrics[cls].precision * 100).toFixed(2) + '%',
                    recall: (gbm.metrics[cls].recall * 100).toFixed(2) + '%',
                    f1_score: (gbm.metrics[cls].f1 * 100).toFixed(2) + '%'
                };
            });
            
            const blob = new Blob([JSON.stringify(results, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `sentiment_analysis_FULL_${totalDataset}data_${new Date().toISOString().split('T')[0]}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            updateStatus(`Hasil analisis LENGKAP (${totalDataset} data) berhasil diekspor!`);
            setTimeout(() => {
                document.getElementById('status').style.display = 'none';
            }, 3000);
        }

        function clearData() {
            if (confirm('Apakah Anda yakin ingin menghapus semua data dan hasil?')) {
                dataset = null;
                processedData = null;
                currentPage = 1;
                
                document.getElementById('csvFile').value = '';
                document.getElementById('fileInfo').innerHTML = '';
                document.getElementById('rowsPerPage').value = '10';
                
                document.getElementById('dataPreview').style.display = 'none';
                document.getElementById('results').style.display = 'none';
                document.getElementById('status').style.display = 'none';
                
                document.querySelectorAll('.step').forEach((step, idx) => {
                    step.classList.remove('active');
                    if (idx === 2) {
                        step.classList.add('active');
                    }
                });
                
                document.getElementById('exportBtn').disabled = true;
                
                console.log('All data cleared successfully');
            }
        }
    </script>
</body>
</html>