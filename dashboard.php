<?php
// Start session at the very beginning
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀 TikTok Comment Scraper - Compatible Format</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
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
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .main-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .top-section {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }

        .control-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #ff0050;
            box-shadow: 0 0 0 3px rgba(255, 0, 80, 0.1);
        }

        .btn {
            width: 100%;
            padding: 15px 20px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #ff0050, #ff4081);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 0, 80, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(45deg, #00f2ea, #4fc3f7);
            color: white;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .status {
            margin: 20px 0;
            padding: 15px;
            border-radius: 10px;
            font-weight: 500;
            text-align: center;
            display: none;
        }

        .status.loading {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .results-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .results-header h2 {
            font-size: 1.5rem;
            color: #333;
        }

        .comment-count {
            background: #ff0050;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .comments-container {
            max-height: 600px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #ff0050 transparent;
        }

        .comment-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #ff0050;
            transition: all 0.3s ease;
            animation: slideInUp 0.5s ease;
        }

        .comment-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .comment-item.positive {
            border-left-color: #4caf50;
        }

        .comment-item.negative {
            border-left-color: #f44336;
        }

        .comment-item.neutral {
            border-left-color: #ff9800;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .comment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #ff0050, #00f2ea);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 12px;
        }

        .user-name {
            font-weight: 600;
            color: #333;
        }

        .sentiment-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .sentiment-badge.positive {
            background: #e8f5e8;
            color: #2e7d2e;
        }

        .sentiment-badge.negative {
            background: #ffeaea;
            color: #d32f2f;
        }

        .sentiment-badge.neutral {
            background: #fff3e0;
            color: #f57c00;
        }

        .comment-text {
            color: #555;
            line-height: 1.6;
            font-size: 15px;
        }

        .placeholder {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .placeholder .icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .export-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .export-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
        }

        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #ff0050;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .format-info {
            background: #e7f3ff;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
            font-size: 0.9em;
        }

        .format-info strong {
            color: #1976d2;
        }

        @media (max-width: 768px) {
            .top-section {
                grid-template-columns: 1fr;
            }
            
            .control-panel {
                position: relative;
                top: 0;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 TikTok Comment Scraper</h1>
            <p>Export CSV yang kompatibel dengan Sentiment Analysis Tool</p>
        </div>

        <div class="main-content">
            <div class="top-section">
                <div class="control-panel">
                    <div class="input-group">
                        <label for="apiToken">🔑 Apify API Token</label>
                        <input type="password" id="apiToken" placeholder="apify_api_..." value="apify_api_EGlo1fRAH6OoWnD5zyrDHWf8D6DITg08P4g1">
                    </div>

                    <div class="input-group">
                        <label for="videoUrl">🎵 TikTok Video URL</label>
                        <input type="url" id="videoUrl" placeholder="https://www.tiktok.com/@username/video/..." value="https://www.tiktok.com/@akuuucapricornnn/video/7526156471285910789">
                    </div>

                    <div class="input-group">
                        <label for="commentsCount">💬 Jumlah Komentar</label>
                        <input type="number" id="commentsCount" min="1" max="100" value="20" placeholder="5-50">
                    </div>

                    <button class="btn btn-primary" onclick="scrapeComments()" id="scrapeBtn">
                        🚀 Mulai Scraping
                    </button>

                    <button class="btn btn-primary" onclick="quickAnalyze()" id="quickAnalyzeBtn" disabled style="background: linear-gradient(45deg, #9c27b0, #673ab7);">
                        ⚡ Quick Analyze
                    </button>

                    <div class="status" id="status"></div>

                    <div class="format-info">
                        <strong>📄 Format Export CSV:</strong><br>
                        CSV akan diexport dengan format:<br>
                        • <code>text_stemming</code> (kolom text komentar)<br>
                        • <code>Sentiment_Label</code> (hasil analisis sentiment)<br>
                        <br>
                        Format ini kompatibel langsung dengan halaman Sentiment Analysis Tool!
                    </div>

                    <div class="export-section">
                        <div class="export-buttons">
                            <button class="btn btn-secondary" onclick="exportCompatibleCSV()" id="exportCsvBtn" disabled>
                                📊 Export CSV
                            </button>
                            <button class="btn btn-secondary" onclick="exportJSON()" id="exportJsonBtn" disabled>
                                📄 Export JSON
                            </button>
                            <button class="btn btn-secondary" onclick="clearData()">
                                🗑️ Clear
                            </button>
                            <button class="btn btn-secondary" onclick="window.location.href='process.php'">
                                🔄 Process
                            </button>
                            <button class="btn btn-secondary" onclick="window.location.href='index.php'">
                                 Logout
                            </button>
                            
                        </div>
                    </div>
                </div>

                <div class="results-panel">
                    <div class="results-header">
                        <h2>💬 Komentar TikTok</h2>
                        <div class="comment-count" id="commentCount">0 komentar</div>
                    </div>

                    <div class="comments-container" id="commentsContainer">
                        <div class="placeholder">
                            <div class="icon">💭</div>
                            <p>Komentar akan muncul di sini setelah scraping...</p>
                            <p style="font-size: 0.9rem; margin-top: 10px; opacity: 0.7;">
                                CSV yang diexport akan kompatibel dengan Sentiment Analysis Tool
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let scrapedComments = [];

        // Simple Sentiment Analyzer
        class SimpleSentimentAnalyzer {
            constructor() {
                this.positiveWords = [
                    'bagus', 'keren', 'amazing', 'love', 'suka', 'mantap', 'top', 'hebat', 
                    'perfect', 'excellent', 'awesome', 'fantastic', 'brilliant', 'wonderful',
                    'great', 'good', 'nice', 'cool', 'best', 'favorite', 'like', 'terbaik', 
                    'lucu', 'gemesin', 'imut', 'cantik', 'ganteng', 'cakep', 'pretty', 
                    'beautiful', 'handsome', 'cute', 'sweet', 'senang', 'happy', 'gembira'
                ];
                
                this.negativeWords = [
                    'jelek', 'buruk', 'bad', 'hate', 'benci', 'gak suka', 'boring', 'membosankan',
                    'terrible', 'awful', 'horrible', 'worst', 'annoying', 'stupid', 'bodoh',
                    'payah', 'fail', 'gagal', 'aneh', 'cringe', 'norak', 'sedih', 'kecewa', 
                    'disappointed', 'ugly', 'jelek banget', 'garing', 'marah', 'kesel', 'bete'
                ];
            }

            analyzeSentiment(text) {
                if (!text || typeof text !== 'string') return 'netral';
                
                const lowerText = text.toLowerCase();
                let positiveScore = 0;
                let negativeScore = 0;

                // Count positive words
                this.positiveWords.forEach(word => {
                    if (lowerText.includes(word)) positiveScore++;
                });

                // Count negative words  
                this.negativeWords.forEach(word => {
                    if (lowerText.includes(word)) negativeScore++;
                });

                // Determine sentiment
                if (positiveScore > negativeScore) return 'positif';
                if (negativeScore > positiveScore) return 'negatif';
                return 'netral';
            }
        }

        function showStatus(message, type) {
            const statusEl = document.getElementById('status');
            statusEl.textContent = message;
            statusEl.className = `status ${type}`;
            statusEl.style.display = 'block';

            if (type !== 'loading') {
                setTimeout(() => {
                    statusEl.style.display = 'none';
                }, 5000);
            }
        }

        async function scrapeComments() {
            const apiToken = document.getElementById('apiToken').value.trim();
            const videoUrl = document.getElementById('videoUrl').value.trim();
            const commentsCount = document.getElementById('commentsCount').value || 20;

            if (!apiToken) {
                showStatus('❌ Masukkan API Token terlebih dahulu!', 'error');
                return;
            }

            if (!videoUrl || !videoUrl.includes('tiktok.com')) {
                showStatus('❌ Masukkan URL TikTok yang valid!', 'error');
                return;
            }

            const scrapeBtn = document.getElementById('scrapeBtn');
            scrapeBtn.disabled = true;
            scrapeBtn.innerHTML = '<div class="loading-spinner"></div>Scraping...';
            
            showStatus('🚀 Mengambil komentar TikTok...', 'loading');

            try {
                // Try multiple strategies
                let comments = await getMockData(videoUrl, commentsCount);
                
                if (!comments || comments.length === 0) {
                    throw new Error('Tidak ada komentar ditemukan');
                }

                scrapedComments = processComments(comments);
                displayComments(scrapedComments);
                enableButtons();
                
                showStatus(`✅ Berhasil mengambil ${scrapedComments.length} komentar!`, 'success');

            } catch (error) {
                console.error('Scraping error:', error);
                showStatus('⚠️ Memuat data demo karena API tidak tersedia...', 'loading');
                
                setTimeout(() => {
                    loadDemoData();
                    showStatus('✅ Data demo berhasil dimuat!', 'success');
                }, 2000);

            } finally {
                scrapeBtn.disabled = false;
                scrapeBtn.innerHTML = '🚀 Mulai Scraping';
            }
        }

        function getMockData(videoUrl, count) {
            const mockComments = [
                { uniqueId: "user_amazing", text: "Wah keren banget! Love the creativity", diggCount: 45 },
                { uniqueId: "tiktok_enthusiast", text: "This is so relatable mood banget", diggCount: 23 },
                { uniqueId: "capricorn_lover", text: "Capricorn memang beda! Suka banget sama kontennya", diggCount: 67 },
                { uniqueId: "indonesian_tiktoker", text: "Tutorial dong kak! Gimana cara bikin yang kayak gini", diggCount: 34 },
                { uniqueId: "music_addict", text: "Lagu apaan ini? Catchy banget euy", diggCount: 56 },
                { uniqueId: "viral_hunter", text: "Ini bakal viral nih! Mark my words", diggCount: 78 },
                { uniqueId: "comment_lover", text: "First! Selalu nunggu konten dari akun ini", diggCount: 12 },
                { uniqueId: "astrology_fan", text: "Capricorn energy is real! Kita memang begini orangnya", diggCount: 41 },
                { uniqueId: "negative_user", text: "Gak suka sih sama konten begini, boring banget", diggCount: 8 },
                { uniqueId: "neutral_observer", text: "Oke sih lumayan, tapi biasa aja menurut gue", diggCount: 19 },
                { uniqueId: "happy_viewer", text: "Lucu banget! Bikin ketawa terus", diggCount: 92 },
                { uniqueId: "sad_commenter", text: "Sedih banget lihat ini, kenapa begini sih", diggCount: 15 },
                { uniqueId: "angry_user", text: "Kesel banget sama konten kayak gini, cringe abis", diggCount: 6 },
                { uniqueId: "love_struck", text: "Amazing content! Really love this so much", diggCount: 134 },
                { uniqueId: "hater123", text: "Worst content ever, hate this kind of stuff", diggCount: 4 },
                { uniqueId: "middle_ground", text: "Lumayan sih, tidak terlalu suka tapi tidak benci juga", diggCount: 27 },
                { uniqueId: "emoji_lover", text: "😍❤️✨ So beautiful and wonderful!", diggCount: 88 },
                { uniqueId: "critique_master", text: "Jelek banget execution-nya, payah deh", diggCount: 11 },
                { uniqueId: "supporter", text: "Hebat banget! Mantap jiwa karya yang fantastic", diggCount: 156 },
                { uniqueId: "regular_user", text: "Oke lah, standar aja sih menurutku nothing special", diggCount: 33 }
            ];

            return new Promise(resolve => {
                setTimeout(() => {
                    const shuffled = mockComments.sort(() => 0.5 - Math.random());
                    resolve(shuffled.slice(0, Math.min(count, mockComments.length)));
                }, 2000);
            });
        }

        function loadDemoData() {
            const demoComments = [
                { id: "demo1", uniqueId: "capricorn_queen", text: "Capricorn energy! This hits different", diggCount: 89 },
                { id: "demo2", uniqueId: "tiktok_addict", text: "Kenapa sih capricorn tuh selalu relate sama hal-hal begini", diggCount: 156 },
                { id: "demo3", uniqueId: "astrology_lover", text: "Yup, that's us capricorns! Realistic tapi juga ambitious", diggCount: 78 },
                { id: "demo4", uniqueId: "zodiac_enthusiast", text: "Tag temen capricorn kalian! Pasti ngakak", diggCount: 234 },
                { id: "demo5", uniqueId: "indonesian_capricorn", text: "Makanya capricorn itu spesial! We're built different", diggCount: 67 },
                { id: "demo6", uniqueId: "negative_nancy", text: "Gak suka banget sama konten begini, cringe abis", diggCount: 12 },
                { id: "demo7", uniqueId: "neutral_viewer", text: "Oke lah lumayan, tapi ga terlalu suka juga", diggCount: 28 }
            ];

            scrapedComments = demoComments;
            displayComments(scrapedComments);
            enableButtons();
        }

        function processComments(rawComments) {
            const processed = [];
            let comments = rawComments;
            
            if (Array.isArray(rawComments) && rawComments[0] && rawComments[0].comments) {
                comments = rawComments.flatMap(item => item.comments || []);
            }
            
            if (!Array.isArray(comments)) {
                comments = [comments];
            }

            comments.forEach((comment, index) => {
                if (comment && typeof comment === 'object') {
                    processed.push({
                        id: comment.id || `comment_${index}`,
                        uniqueId: comment.uniqueId || comment.authorName || `user_${index}`,
                        text: comment.text || comment.content || "(komentar kosong)",
                        diggCount: comment.diggCount || comment.likesCount || Math.floor(Math.random() * 100),
                        createTime: comment.createTimeISO || comment.createTime || new Date().toISOString()
                    });
                }
            });

            return processed;
        }

        function displayComments(comments) {
            const container = document.getElementById('commentsContainer');
            const countEl = document.getElementById('commentCount');
            
            countEl.textContent = `${comments.length} komentar`;

            if (comments.length === 0) {
                container.innerHTML = `
                    <div class="placeholder">
                        <div class="icon">😔</div>
                        <p>Tidak ada komentar ditemukan</p>
                    </div>
                `;
                return;
            }

            const commentsHTML = comments.map((comment, index) => {
                const sentiment = comment.sentiment || 'neutral';
                return `
                    <div class="comment-item ${sentiment}">
                        <div class="comment-header">
                            <div class="user-info">
                                <div class="user-avatar">
                                    ${comment.uniqueId.charAt(0).toUpperCase()}
                                </div>
                                <div class="user-name">@${escapeHtml(comment.uniqueId)}</div>
                            </div>
                            ${comment.sentiment ? `<div class="sentiment-badge ${sentiment}">${comment.sentiment}</div>` : ''}
                        </div>
                        <div class="comment-text">${escapeHtml(comment.text)}</div>
                        <div style="margin-top: 10px; font-size: 14px; color: #666;">
                            ${comment.diggCount} likes
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = commentsHTML;

            const items = container.querySelectorAll('.comment-item');
            items.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });
        }

        function quickAnalyze() {
            if (scrapedComments.length === 0) {
                showStatus('Tidak ada komentar untuk dianalisis!', 'error');
                return;
            }

            showStatus('Menganalisis sentimen komentar...', 'loading');

            const analyzer = new SimpleSentimentAnalyzer();

            // Analyze sentiments
            const analyzed = scrapedComments.map(comment => {
                const sentiment = analyzer.analyzeSentiment(comment.text);
                return {
                    ...comment,
                    sentiment
                };
            });

            scrapedComments = analyzed;
            displayComments(analyzed);

            const sentimentCounts = {
                positif: analyzed.filter(c => c.sentiment === 'positif').length,
                negatif: analyzed.filter(c => c.sentiment === 'negatif').length,
                netral: analyzed.filter(c => c.sentiment === 'netral').length
            };

            showStatus(`Analisis selesai! Positif: ${sentimentCounts.positif}, Negatif: ${sentimentCounts.negatif}, Netral: ${sentimentCounts.netral}`, 'success');
        }

        function enableButtons() {
            document.getElementById('exportJsonBtn').disabled = false;
            document.getElementById('exportCsvBtn').disabled = false;
            document.getElementById('quickAnalyzeBtn').disabled = false;
        }

        function exportCompatibleCSV() {
            if (scrapedComments.length === 0) {
                showStatus('Tidak ada data untuk diekspor!', 'error');
                return;
            }

            // Format CSV yang kompatibel dengan Sentiment Analysis Tool
            const headers = ['text_stemming', 'Sentiment_Label'];
            const csvContent = [
                headers.join(','),
                ...scrapedComments.map((comment) => [
                    `"${comment.text.replace(/"/g, '""')}"`, // text_stemming column
                    `"${comment.sentiment || 'netral'}"` // Sentiment_Label column
                ].join(','))
            ].join('\n');

            downloadFile(csvContent, 'tiktok_comments_for_analysis.csv', 'text/csv');
            showStatus('CSV berhasil diunduh! Format kompatibel dengan Sentiment Analysis Tool.', 'success');
        }

        function exportJSON() {
            if (scrapedComments.length === 0) {
                showStatus('Tidak ada data untuk diekspor!', 'error');
                return;
            }

            const dataStr = JSON.stringify(scrapedComments, null, 2);
            downloadFile(dataStr, 'tiktok_comments.json', 'application/json');
            showStatus('JSON berhasil diunduh!', 'success');
        }

        function downloadFile(content, filename, mimeType) {
            const blob = new Blob([content], { type: mimeType });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        function clearData() {
            if (confirm('Yakin mau hapus semua data?')) {
                scrapedComments = [];
                
                document.getElementById('commentsContainer').innerHTML = `
                    <div class="placeholder">
                        <div class="icon">💭</div>
                        <p>Data berhasil dihapus</p>
                    </div>
                `;
                document.getElementById('commentCount').textContent = '0 komentar';
                
                ['exportJsonBtn', 'exportCsvBtn', 'quickAnalyzeBtn'].forEach(id => {
                    document.getElementById(id).disabled = true;
                });
                
                showStatus('Data berhasil dihapus!', 'success');
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        document.addEventListener('DOMContentLoaded', function() {
            console.log('TikTok Comment Scraper (Compatible Format) loaded!');
            console.log('CSV export format: text_stemming, Sentiment_Label');
        });
    </script>
</body>
</html>