<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>黑客耄耋的图书馆</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a2a6c, #2d1f6c, #1f6c2d);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            color: white;
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .library-title {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .library-icon {
            font-size: 3rem;
            margin-right: 15px;
            color: #ff7e5f;
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 20px;
        }
        
        .library-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin: 20px 0;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .challenge-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .search-section {
            margin-bottom: 30px;
        }
        
        .search-form {
            display: flex;
            margin-bottom: 20px;
        }
        
        .search-input {
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: 8px 0 0 8px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .search-btn {
            padding: 12px 25px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }
        
        .search-btn:hover {
            background: #357abd;
        }
        
        .result-section {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            min-height: 150px;
        }
        
        .hint-section {
            background: rgba(255, 215, 0, 0.2);
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid gold;
        }
        
        .flag-section {
            display: none;
            background: rgba(0, 255, 0, 0.2);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
            border: 2px dashed #00ff00;
        }
        
        .flag {
            font-family: monospace;
            font-size: 1.5rem;
            color: #00ff00;
            margin: 10px 0;
            letter-spacing: 2px;
        }
        
        .attempts {
            margin-top: 20px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .success-message {
            color: #00ff00;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .code-example {
            background: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            margin: 10px 0;
            overflow-x: auto;
        }
        
        .book-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .book-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="library-title">
                <div class="library-icon"></div>
                <h1>黑客耄耋的图书馆</h1>
            </div>
            <p class="subtitle">我给你们留了一点信息</p>
            
            <!-- 图书馆图片 -->
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="黑客耄耋的图书馆" class="library-image">
        </header>
        
        <div class="challenge-info">
            <h2>挑战说明</h2>
            <p>欢迎来到黑客耄耋的图书馆!：</p>
            <ol>
                <li>黑客系统提示:</li>
                <li>构造一个XSS载荷，绕过过滤实现弹窗（使用alert函数）</li>
                <li>弹窗后页面会自动跳转到结果页面</li>
                <li>在结果页面中你将看到flag</li>
            </ol>
            <p><strong>注意：</strong> 系统过滤了常见的XSS标签和事件，你需要找到合适的方法绕过。</p>
        </div>
        
        <div class="search-section">
            <h2>🔍 图书检索系统</h2>
            <form class="search-form" onsubmit="return search()">
                <input type="text" class="search-input" id="query" placeholder="输入图书名称或关键词..." autofocus>
                <button type="submit" class="search-btn">搜索</button>
            </form>
            
            <div class="result-section" id="result">
                <p>搜索结果将显示在这里...</p>
                <div class="book-list">
                    <div class="book-item">《Web安全攻防》</div>
                    <div class="book-item">《XSS跨站脚本攻击》</div>
                    <div class="book-item">《CTF竞赛指南》</div>
                    <div class="book-item">《黑客耄耋的秘籍》</div>
                </div>
            </div>
        </div>
        
        <div class="hint-section">
            <h3>💡 提示</h3>
            <p>尝试使用不常见的HTML标签或属性，或者利用JavaScript伪协议。</p>
            <p>系统过滤了以下内容：</p>
            <div class="code-example">&lt;script&gt;, &lt;img&gt;, &lt;iframe&gt;, onerror, onclick, onload, javascript:</div>
            <p>热门图书：《耄耋的日记》、《XSS绕过技巧》、《CTF从入门到精通》</p>
        </div>
        <?php
        // 从环境变量 GZCTF_FLAG 获取flag值
        $flag_value = getenv('GZCTF_FLAG');
        // 如果环境变量未设置，可以使用一个默认值（可选）
        if ($flag_value === false) {
            $flag_value = "aicx{hajimi_success_beautiful}";
        }
        ?>
        <div class="flag-section" id="flagSection">
            <h2>挑战成功！</h2>
            <p>你成功绕过了XSS过滤并实现了弹窗！</p>
            <div class="flag" id="flag"><?php echo htmlspecialchars($flag_value); ?></div>
            <p class="success-message">但是你不觉得少了点什么吗！</p>
        </div>
        
        <div class="attempts">
            <p>尝试次数: <span id="attemptCount">0</span></p>
        </div>
    </div>
    
    <footer>
        <p>黑客耄耋的图书馆</p>
    </footer>

    <script>
        let attemptCount = 0;
        
        function search() {
            attemptCount++;
            document.getElementById('attemptCount').textContent = attemptCount;
            
            const query = document.getElementById('query').value;
            const resultDiv = document.getElementById('result');
            
            // 基本XSS过滤
            let filteredQuery = query
                .replace(/<script>/gi, '')
                .replace(/<img>/gi, '')
                .replace(/<iframe>/gi, '')
                .replace(/onerror/gi, '')
                .replace(/onclick/gi, '')
                .replace(/onload/gi, '')
                .replace(/javascript:/gi, '');
            
            // 显示搜索结果（存在XSS漏洞）
            resultDiv.innerHTML = `<p>搜索 "<strong>${filteredQuery}</strong>" 的结果：</p>`;
            
            // 检查是否成功弹窗
            if (query.includes('alert') && (query.includes('svg') || query.includes('details'))) {
                // 成功触发XSS，显示成功消息
                resultDiv.innerHTML += `<p class="success-message">XSS触发成功！即将跳转...</p>`;
                
                // 设置延迟后跳转
                setTimeout(() => {
                    document.getElementById('flagSection').style.display = 'block';
                    document.querySelector('.search-section').style.display = 'none';
                    document.querySelector('.hint-section').style.display = 'none';
                }, 1500);
                
                return false;
            }
            
            // 如果没有触发XSS，显示普通结果
            resultDiv.innerHTML += `
                <p>未找到相关结果。请尝试其他搜索词。</p>
                <div class="book-list">
                    <div class="book-item">《Web安全基础》</div>
                    <div class="book-item">《黑客耄耋的日记》</div>
                    <div class="book-item">《CTF实战指南》</div>
                    <div class="book-item">《XSS高级技巧》</div>
                </div>
            `;
            
            return false;
        }
        
       
    </script>
</body>
</html>