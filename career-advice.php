<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$db = isset($conn) ? $conn : (isset($pdo) ? $pdo : null);

$userName = $_SESSION['user_name'] ?? 'ARSH';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$validCategories = [
    'resume-building',
    'interview-prep',
    'career-growth'
];

if (!in_array($category, $validCategories, true)) {
    $category = '';
}

// Built-in article images (no folder or internet needed)
$localImages = [
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMWQ0ZWQ4Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMzhiZGY4Ii8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjIzNSIgeT0iMTA1IiB3aWR0aD0iMTMwIiBoZWlnaHQ9IjE3MCIgcng9IjEyIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOTUiLz48cmVjdCB4PSIyNTUiIHk9IjEzMCIgd2lkdGg9IjYwIiBoZWlnaHQ9IjEwIiByeD0iNSIgZmlsbD0iIzI1NjNlYiIvPjxyZWN0IHg9IjI1NSIgeT0iMTU1IiB3aWR0aD0iOTAiIGhlaWdodD0iNyIgcng9IjMuNSIgZmlsbD0iIzk0YTNiOCIvPjxyZWN0IHg9IjI1NSIgeT0iMTc1IiB3aWR0aD0iOTAiIGhlaWdodD0iNyIgcng9IjMuNSIgZmlsbD0iIzk0YTNiOCIvPjxyZWN0IHg9IjI1NSIgeT0iMTk1IiB3aWR0aD0iNzAiIGhlaWdodD0iNyIgcng9IjMuNSIgZmlsbD0iIzk0YTNiOCIvPjxyZWN0IHg9IjI1NSIgeT0iMjI1IiB3aWR0aD0iOTAiIGhlaWdodD0iNyIgcng9IjMuNSIgZmlsbD0iI2NiZDVlMSIvPjxyZWN0IHg9IjI1NSIgeT0iMjQ1IiB3aWR0aD0iNTUiIGhlaWdodD0iNyIgcng9IjMuNSIgZmlsbD0iI2NiZDVlMSIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMGY3NjZlIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMjJkM2VlIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxwYXRoIGQ9Ik0yMDAgMTIwaDEzMGExNCAxNCAwIDAgMSAxNCAxNHY2NmExNCAxNCAwIDAgMS0xNCAxNGgtNzBsLTM0IDI4di0yOGgtMjZhMTQgMTQgMCAwIDEtMTQtMTR2LTY2YTE0IDE0IDAgMCAxIDE0LTE0eiIgZmlsbD0iI2ZmZiIgb3BhY2l0eT0iLjk1Ii8+PHBhdGggZD0iTTMwMCAyMTVoMTAwYTE0IDE0IDAgMCAxIDE0IDE0djUyYTE0IDE0IDAgMCAxLTE0IDE0aC0xNnYyNmwtMzAtMjZoLTU0YTE0IDE0IDAgMCAxLTE0LTE0di01MmExNCAxNCAwIDAgMSAxNC0xNHoiIGZpbGw9IiNiYWU2ZmQiLz48Y2lyY2xlIGN4PSIyMjUiIGN5PSIxNjciIHI9IjgiIGZpbGw9IiMwZjc2NmUiLz48Y2lyY2xlIGN4PSIyNjUiIGN5PSIxNjciIHI9IjgiIGZpbGw9IiMwZjc2NmUiLz48Y2lyY2xlIGN4PSIzMDUiIGN5PSIxNjciIHI9IjgiIGZpbGw9IiMwZjc2NmUiLz48L3N2Zz4=',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjNDMzOGNhIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjNjBhNWZhIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjE5MCIgeT0iMjMwIiB3aWR0aD0iNDIiIGhlaWdodD0iNjAiIHJ4PSI2IiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOSIvPjxyZWN0IHg9IjI1MCIgeT0iMTkwIiB3aWR0aD0iNDIiIGhlaWdodD0iMTAwIiByeD0iNiIgZmlsbD0iI2ZmZiIgb3BhY2l0eT0iLjkiLz48cmVjdCB4PSIzMTAiIHk9IjE1MCIgd2lkdGg9IjQyIiBoZWlnaHQ9IjE0MCIgcng9IjYiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii45Ii8+PHJlY3QgeD0iMzcwIiB5PSIxMTAiIHdpZHRoPSI0MiIgaGVpZ2h0PSIxODAiIHJ4PSI2IiBmaWxsPSIjYmFlNmZkIi8+PHBhdGggZD0iTTE5NSAyMDBsNzAtNTAgNTUgMjAgODAtNzAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iI2ZmZiIgc3Ryb2tlLXdpZHRoPSI4IiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz48cGF0aCBkPSJNMzg1IDEwMGgzMHYzMCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjZmZmIiBzdHJva2Utd2lkdGg9IjgiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMDM2OWExIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMmRkNGJmIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjE3MCIgeT0iMTEwIiB3aWR0aD0iMjYwIiBoZWlnaHQ9IjE4MCIgcng9IjE2IiBmaWxsPSIjMGIxMzI5IiBvcGFjaXR5PSIuODUiLz48Y2lyY2xlIGN4PSIxOTUiIGN5PSIxMzIiIHI9IjYiIGZpbGw9IiNmODcxNzEiLz48Y2lyY2xlIGN4PSIyMTUiIGN5PSIxMzIiIHI9IjYiIGZpbGw9IiNmYmJmMjQiLz48Y2lyY2xlIGN4PSIyMzUiIGN5PSIxMzIiIHI9IjYiIGZpbGw9IiM0YWRlODAiLz48cGF0aCBkPSJNMjY1IDE5MGwtMzggMzAgMzggMzAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzM4YmRmOCIgc3Ryb2tlLXdpZHRoPSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+PHBhdGggZD0iTTMzNSAxOTBsMzggMzAtMzggMzAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzM4YmRmOCIgc3Ryb2tlLXdpZHRoPSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+PHBhdGggZD0iTTMxNSAxODBsLTMwIDgwIiBzdHJva2U9IiNmZmYiIHN0cm9rZS13aWR0aD0iMTAiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMWU0MGFmIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjODE4Y2Y4Ii8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjE5MCIgeT0iMTEwIiB3aWR0aD0iMjIwIiBoZWlnaHQ9IjE4MCIgcng9IjE2IiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOTUiLz48cmVjdCB4PSIxOTAiIHk9IjExMCIgd2lkdGg9IjIyMCIgaGVpZ2h0PSI1NSIgcng9IjE2IiBmaWxsPSIjYmZkYmZlIi8+PGNpcmNsZSBjeD0iMjUwIiBjeT0iMTg1IiByPSIzMiIgZmlsbD0iIzI1NjNlYiIvPjxjaXJjbGUgY3g9IjI1MCIgY3k9IjE3NiIgcj0iMTIiIGZpbGw9IiNmZmYiLz48cGF0aCBkPSJNMjI4IDIwN2EyMiAxOCAwIDAgMSA0NCAweiIgZmlsbD0iI2ZmZiIvPjxyZWN0IHg9IjMwMCIgeT0iMTc4IiB3aWR0aD0iODUiIGhlaWdodD0iOSIgcng9IjQuNSIgZmlsbD0iIzY0NzQ4YiIvPjxyZWN0IHg9IjMwMCIgeT0iMjAwIiB3aWR0aD0iNjAiIGhlaWdodD0iOCIgcng9IjQiIGZpbGw9IiNjYmQ1ZTEiLz48cmVjdCB4PSIyMTUiIHk9IjI0NSIgd2lkdGg9IjE1MCIgaGVpZ2h0PSI4IiByeD0iNCIgZmlsbD0iI2NiZDVlMSIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMDc1OTg1Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjYTc4YmZhIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjE3NSIgeT0iMTMwIiB3aWR0aD0iMjUwIiBoZWlnaHQ9IjE2MCIgcng9IjE2IiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOTUiLz48cGF0aCBkPSJNMTc1IDE0NmwxMjUgOTAgMTI1LTkwIiBmaWxsPSJub25lIiBzdHJva2U9IiMyNTYzZWIiIHN0cm9rZS13aWR0aD0iOSIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPjxwYXRoIGQ9Ik0xNzUgMjkwbDkwLTgwTTQyNSAyOTBsLTkwLTgwIiBmaWxsPSJub25lIiBzdHJva2U9IiNjYmQ1ZTEiIHN0cm9rZS13aWR0aD0iNyIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIi8+PGNpcmNsZSBjeD0iNDI1IiBjeT0iMTMwIiByPSIyOCIgZmlsbD0iIzM4YmRmOCIvPjxwYXRoIGQ9Ik00MTMgMTMwbDkgOSAxNy0xOCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjZmZmIiBzdHJva2Utd2lkdGg9IjciIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMDQ3ODU3Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMzhiZGY4Ii8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxjaXJjbGUgY3g9IjMwMCIgY3k9IjIwMCIgcj0iOTIiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii45NSIvPjxjaXJjbGUgY3g9IjMwMCIgY3k9IjIwMCIgcj0iNzQiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzEwYjk4MSIgc3Ryb2tlLXdpZHRoPSI4Ii8+PHBhdGggZD0iTTMzMCAxNjVjLTYtMTItMjItMTgtMzYtMTQtMTYgNC0yMCAyMi02IDMwIDE0IDggMzggOCA0NiAyMiA4IDE0LTYgMzAtMjQgMzAtMTYgMC0zMC04LTM2LTIyTTMwMCAxNDB2MThNMzAwIDI0MnYxOCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjMDQ3ODU3IiBzdHJva2Utd2lkdGg9IjEyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz48Y2lyY2xlIGN4PSI0NDAiIGN5PSIxMTUiIHI9IjIyIiBmaWxsPSIjYmFlNmZkIi8+PGNpcmNsZSBjeD0iMTYyIiBjeT0iMjg1IiByPSIxNiIgZmlsbD0iI2JhZTZmZCIvPjwvc3ZnPg==',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjNmQyOGQ5Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMzhiZGY4Ii8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxjaXJjbGUgY3g9IjMwMCIgY3k9IjE5MCIgcj0iMzAiIGZpbGw9IiNmZmYiLz48Y2lyY2xlIGN4PSIxOTAiIGN5PSIxNDAiIHI9IjI0IiBmaWxsPSIjYmZkYmZlIi8+PGNpcmNsZSBjeD0iNDEwIiBjeT0iMTQwIiByPSIyNCIgZmlsbD0iI2JmZGJmZSIvPjxjaXJjbGUgY3g9IjIwMCIgY3k9IjI3MCIgcj0iMjQiIGZpbGw9IiNiZmRiZmUiLz48Y2lyY2xlIGN4PSI0MDAiIGN5PSIyNzAiIHI9IjI0IiBmaWxsPSIjYmZkYmZlIi8+PHBhdGggZD0iTTMwMCAxOTBMMTkwIDE0ME0zMDAgMTkwTDQxMCAxNDBNMzAwIDE5MEwyMDAgMjcwTTMwMCAxOTBMNDAwIDI3MCIgc3Ryb2tlPSIjZmZmIiBzdHJva2Utd2lkdGg9IjYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjxwYXRoIGQ9Ik0yNzYgMjI4YTI0IDIwIDAgMCAxIDQ4IDB6IiBmaWxsPSIjZmZmIi8+PC9zdmc+',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMGU3NDkwIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjYTc4YmZhIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxyZWN0IHg9IjE5NSIgeT0iMTIwIiB3aWR0aD0iMjEwIiBoZWlnaHQ9IjEzNSIgcng9IjEyIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOTUiLz48cmVjdCB4PSIyMTAiIHk9IjEzNSIgd2lkdGg9IjE4MCIgaGVpZ2h0PSIxMDUiIHJ4PSI2IiBmaWxsPSIjYmZkYmZlIi8+PHBhdGggZD0iTTE3MCAyNjJoMjYwbC0xNCAyMmExNCAxNCAwIDAgMS0xMiA3SDE5NmExNCAxNCAwIDAgMS0xMi03eiIgZmlsbD0iI2ZmZiIgb3BhY2l0eT0iLjkiLz48Y2lyY2xlIGN4PSIzMDAiIGN5PSIxODAiIHI9IjIyIiBmaWxsPSIjMjU2M2ViIi8+PHBhdGggZD0iTTI3MCAyMzVhMzAgMjYgMCAwIDEgNjAgMHoiIGZpbGw9IiMyNTYzZWIiLz48L3N2Zz4=',
    'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2MDAgNDAwIiB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjOWQxNzRkIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjMzhiZGY4Ii8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3Qgd2lkdGg9IjYwMCIgaGVpZ2h0PSI0MDAiIGZpbGw9InVybCgjZykiLz48Y2lyY2xlIGN4PSI3MCIgY3k9IjYwIiByPSIxMTAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4wOCIvPjxjaXJjbGUgY3g9IjU0MCIgY3k9IjM1MCIgcj0iMTQwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuMDgiLz48Y2lyY2xlIGN4PSI1MjAiIGN5PSI2MCIgcj0iNDAiIGZpbGw9IiNmZmYiIG9wYWNpdHk9Ii4xMCIvPjxjaXJjbGUgY3g9IjI5MCIgY3k9IjIwNSIgcj0iMTAwIiBmaWxsPSIjZmZmIiBvcGFjaXR5PSIuOTUiLz48Y2lyY2xlIGN4PSIyOTAiIGN5PSIyMDUiIHI9IjcyIiBmaWxsPSIjYmZkYmZlIi8+PGNpcmNsZSBjeD0iMjkwIiBjeT0iMjA1IiByPSI0NCIgZmlsbD0iI2ZmZiIvPjxjaXJjbGUgY3g9IjI5MCIgY3k9IjIwNSIgcj0iMTgiIGZpbGw9IiMyNTYzZWIiLz48cGF0aCBkPSJNMjkwIDIwNUw0MzAgOTUiIHN0cm9rZT0iIzBiMTMyOSIgc3Ryb2tlLXdpZHRoPSI5IiBzdHJva2UtbGluZWNhcD0icm91bmQiLz48cGF0aCBkPSJNNDEyIDkybDMwLTYtNiAzMHoiIGZpbGw9IiMwYjEzMjkiLz48L3N2Zz4=',
];

$articles = [];

if ($db instanceof mysqli) {

    $conditions = ["status = 'published'"];
    $types = '';
    $params = [];

    if ($search !== '') {
        $conditions[] = '(title LIKE ? OR content LIKE ?)';
        $term = '%' . $search . '%';
        $types .= 'ss';
        $params[] = $term;
        $params[] = $term;
    }

    if ($category !== '') {
        $conditions[] = 'category = ?';
        $types .= 's';
        $params[] = $category;
    }

    $sql = 'SELECT * FROM articles WHERE '
         . implode(' AND ', $conditions)
         . ' ORDER BY created_at DESC, id DESC';

    $stmt = $db->prepare($sql);

    if ($stmt) {
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $articles[] = $row;
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Career Advice - JobConnect</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="career-advice-style.css">
</head>

<body>

<div class="app-container">

    <!-- HEADER -->

    <header>

        <a href="index.php" class="logo">JobConnect</a>

        <nav>
            <a href="index.php">Home</a>
            <a href="jobs.php">Find Jobs</a>
            <a href="companies.php">Companies</a>
            <a href="career-advice.php" class="active">Career Advice</a>
			<a href="plans.php">My Plan</a>
			<a href="my-applications.php">My Applications</a>
        </nav>

        <div class="nav-buttons">

            <span class="user-greeting">
                Hello, <?php echo htmlspecialchars($userName); ?>
            </span>

            <a href="logout.php" class="logout-btn">
                Log Out
            </a>

        </div>

    </header>

    <!-- MAIN CONTENT -->

    <div class="main-layout">

        <div class="left-content">

            <!-- HERO SECTION -->

            <div class="hero-section">

                <h1>Career Advice</h1>

                <p>
                    Tips, guides and resources to help you grow your career.
                </p>

                <form action="career-advice.php"
                      method="GET"
                      class="search-box">

                    <div class="search-input">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Search articles..."
                        >

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                </form>

            </div>

            <!-- CATEGORIES -->

            <h2 class="section-title">Explore Topics</h2>

            <div class="advice-cat-grid">

                <a href="career-advice.php?category=resume-building"
                   class="advice-cat-card">

                    <i class="fa-solid fa-file-contract"></i>

                    <h4>Resume Building</h4>

                    <p>Templates & Pro Tips</p>

                </a>

                <a href="career-advice.php?category=interview-prep"
                   class="advice-cat-card">

                    <i class="fa-solid fa-user-check"></i>

                    <h4>Interview Prep</h4>

                    <p>Questions & Answers</p>

                </a>

                <a href="career-advice.php?category=career-growth"
                   class="advice-cat-card">

                    <i class="fa-solid fa-chart-line"></i>

                    <h4>Career Growth</h4>

                    <p>Salary & Promotions</p>

                </a>

            </div>

            <!-- LATEST ARTICLES -->

            <h2 class="section-title">Latest Articles</h2>

            <?php if (!empty($articles)): ?>

                <?php foreach ($articles as $article): ?>

                    <a href="article-view.php?id=<?php echo (int)$article['id']; ?>"
                       class="article-card">

                        <?php
                        // Each article gets a different local image based on its id
                        $articleImg = $localImages[((int)$article['id'] - 1) % count($localImages)];
                        ?>

                        <img
                            src="<?php echo htmlspecialchars($articleImg, ENT_QUOTES, 'UTF-8'); ?>"
                            class="article-img"
                            alt="Article Image"
                            loading="lazy"
                        >

                        <div class="article-body">

                            <h3>
                                <?php echo htmlspecialchars($article['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($article['content']); ?>
                            </p>

                            <span class="article-meta">
                                <?php echo htmlspecialchars($article['meta'] ?? ''); ?>
                            </span>

                        </div>

                    </a>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="no-articles-box">

                    <p>No articles found matching your search.</p>

                </div>

            <?php endif; ?>

        </div>

        <!-- RIGHT SIDEBAR -->

        <div class="right-sidebar">

            <div class="widget-box">

                <h4>Popular Career Guides</h4>

                <a href="career-advice.php?search=Full%20Stack%20Roadmap"
                   class="widget-item">

                    <i class="fa-solid fa-circle-check"></i>
                    <span>Full-Stack Roadmap 2026</span>

                </a>

                <a href="career-advice.php?search=PHP%20MySQL"
                   class="widget-item">

                    <i class="fa-solid fa-circle-check"></i>
                    <span>PHP/MySQL Project Portfolio Guide</span>

                </a>

                <a href="career-advice.php?search=LinkedIn%20Optimization"
                   class="widget-item">

                    <i class="fa-solid fa-circle-check"></i>
                    <span>LinkedIn Profile Optimization</span>

                </a>

                <a href="career-advice.php?search=Cover%20Letter"
                   class="widget-item">

                    <i class="fa-solid fa-circle-check"></i>
                    <span>Cover Letter Guide</span>

                </a>

            </div>

            <div class="cta-card">

                <h4>Ready to take the next step in your career?</h4>

                <a href="signup.php" class="btn btn-primary cta-full-btn">
                    Create Free Account
                </a>

            </div>

            <div class="cta-card">

                <h4>Explore top hiring tech companies.</h4>

                <a href="companies.php" class="btn btn-dark cta-full-btn">
                    View Directory
                </a>

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <footer>

        <div class="footer-grid">

            <div class="footer-col">

                <h3>JobConnect</h3>

                <p>
                    Connecting talented professionals with top global
                    companies. Your next career move starts here.
                </p>

            </div>

            <div class="footer-col">

                <h3>Quick Links</h3>

                <ul>
                    <li><a href="jobs.php">Find Jobs</a></li>
                    <li><a href="companies.php">Companies</a></li>
                    <li><a href="career-advice.php">Career Advice</a></li>
                </ul>

            </div>

            <div class="footer-col">

                <h3>Company</h3>

                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>

            </div>

            <div class="footer-col">

                <h3>Legal</h3>

                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>

            </div>

        </div>

        <div class="footer-bottom">

            <span>
                &copy; 2026 JobConnect. All rights reserved.
            </span>

        </div>

    </footer>

</div>

<?php include 'chat-widget.php'; ?>

</body>
</html>
