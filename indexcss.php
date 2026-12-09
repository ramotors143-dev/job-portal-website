/* Body & Main Layout Dark Mode */
body {
    background-color: #0f172a;
    color: #f8fafc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.app-container {
    background-color: #0f172a;
    min-height: 100vh;
}

/* Header Dark Mode */
header {
    background-color: #1e293b;
    border-bottom: 1px solid #334155;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: #ffffff;
    font-size: 22px;
    font-weight: bold;
    text-decoration: none;
}

.nav-center a {
    color: #cbd5e1;
    text-decoration: none;
    margin: 0 10px;
}

.nav-center a:hover {
    color: #ffffff;
}

.nav-divider {
    color: #475569;
}

/* Hero Section Dark Mode */
.hero-section {
    background-color: #1e293b;
    border: 1px solid #334155;
    padding: 50px 20px;
    border-radius: 12px;
    text-align: center;
    margin: 20px auto;
    max-width: 1000px;
}

.hero-title {
    color: #ffffff;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.hero-subtitle {
    color: #94a3b8;
    font-size: 16px;
    margin-bottom: 30px;
}

/* Search Box Dark Mode */
.search-box-container {
    background-color: #0f172a;
    border: 1px solid #334155;
    border-radius: 8px;
    padding: 8px;
    display: flex;
    align-items: center;
    max-width: 700px;
    margin: 0 auto;
}

.search-input-group {
    display: flex;
    align-items: center;
    flex: 1;
    padding: 0 10px;
}

.search-input-group i {
    color: #64748b;
    margin-right: 10px;
}

.search-input-group input {
    background: transparent;
    border: none;
    outline: none;
    color: #ffffff;
    width: 100%;
    font-size: 14px;
}

.search-input-group input::placeholder {
    color: #64748b;
}

.search-divider {
    width: 1px;
    height: 25px;
    background-color: #334155;
}

.search-btn {
    background-color: #2563eb;
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
}

.search-btn:hover {
    background-color: #1d4ed8;
}

/* Job Categories Cards Dark Mode */
.section-title {
    color: #ffffff;
    margin-top: 40px;
    margin-bottom: 20px;
}

.categories-grid {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.category-card {
    background-color: #1e293b;
    border: 1px solid #334155;
    color: #f1f5f9;
    padding: 20px;
    border-radius: 8px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    width: 160px;
    transition: transform 0.2s, border-color 0.2s;
}

.category-card i {
    font-size: 24px;
    color: #38bdf8;
}

.category-card:hover {
    border-color: #38bdf8;
    transform: translateY(-2px);
}

/* Feature Section Dark Mode */
.features-section {
    margin-top: 50px;
    text-align: center;
}

.features-grid {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.feature-item {
    background-color: #1e293b;
    border: 1px solid #334155;
    padding: 20px;
    border-radius: 8px;
    flex: 1;
    max-width: 300px;
    text-align: left;
}

.feature-item h4 {
    color: #ffffff;
    margin-top: 0;
}

.feature-item p {
    color: #94a3b8;
    font-size: 14px;
}

/* Footer Dark Mode */
footer {
    background-color: #0b1120;
    border-top: 1px solid #1e293b;
    padding: 40px 20px 20px;
    margin-top: 60px;
}

.footer-grid {
    display: flex;
    justify-content: space-around;
    max-width: 1100px;
    margin: 0 auto;
}

.footer-col h3 {
    color: #ffffff;
    font-size: 16px;
    margin-bottom: 15px;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 8px;
}

.footer-col ul li a {
    color: #94a3b8;
    text-decoration: none;
    font-size: 14px;
}

.footer-col ul li a:hover {
    color: #ffffff;
}

.footer-bottom {
    text-align: center;
    color: #64748b;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #1e293b;
    font-size: 13px;
}