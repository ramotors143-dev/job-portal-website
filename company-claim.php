<?php
/*
 * Finds the company a company account belongs to - by NAME.
 *   jcResolveCompany($conn, $typedName)  -> official company name in the jobs table, or null
 *   jcClaimCompany($conn, $userId, $typedName) -> ['status' => 'linked'|'none', 'name' => ..., 'jobs' => count]
 *
 * Full name, short name or extra words all work:
 *   "Microsoft", "Microsoft Limited Private Company", "MICROSOFT Pvt. Ltd.", "Micro"  ->  Microsoft
 * Every account that types the name of a company sees that company's jobs and applicants.
 */
if (!function_exists('jcClaimCompany')) {

    function jcNameTokens(string $s): array
    {
        $s = strtolower(str_replace('&', ' and ', $s));
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s);
        $stop = ['company', 'companies', 'co', 'pvt', 'private', 'ltd', 'limited', 'inc', 'incorporated',
                 'corp', 'corporation', 'llc', 'llp', 'plc', 'the', 'and', 'group', 'india', 'official'];
        $out = [];
        foreach (explode(' ', trim($s)) as $t) {
            if ($t !== '' && !in_array($t, $stop, true)) {
                $out[] = $t;
            }
        }
        return $out;
    }

    /* true when all words of $small appear, in the same order and together, inside $big */
    function jcTokensInside(array $small, array $big): bool
    {
        $n = count($small);
        if ($n === 0 || $n > count($big)) {
            return false;
        }
        for ($i = 0; $i + $n <= count($big); $i++) {
            if (array_slice($big, $i, $n) === $small) {
                return true;
            }
        }
        return false;
    }

    /* like jcTokensInside, but a typed word may be only the START of a company word ("micro" ~ "microsoft") */
    function jcTokensLoose(array $typed, array $cand): bool
    {
        $n = count($typed);
        if ($n === 0 || $n > count($cand)) {
            return false;
        }
        for ($i = 0; $i + $n <= count($cand); $i++) {
            $ok = true;
            for ($k = 0; $k < $n; $k++) {
                $t = $typed[$k];
                $c = $cand[$i + $k];
                if ($t !== $c && !(strlen($t) >= 4 && strpos($c, $t) === 0)) {
                    $ok = false;
                    break;
                }
            }
            if ($ok) {
                return true;
            }
        }
        return false;
    }

    function jcResolveCompany(mysqli $conn, string $typedName): ?string
    {
        $typed = jcNameTokens($typedName);
        if (!$typed) {
            return null;
        }
        $best = 0;
        $canonical = null;
        $loose = [];
        $rs = $conn->query("SELECT DISTINCT company_name FROM jobs");
        while ($rs && ($row = $rs->fetch_assoc())) {
            $name = (string)$row['company_name'];
            $cand = jcNameTokens($name);
            $len  = strlen(implode('', $cand));
            if ($len < 2) {
                continue;
            }
            if ($cand === $typed) {
                $score = 1000 + $len;
            } elseif (jcTokensInside($cand, $typed)) {
                $score = $len;                       // typed more words than the company ("Microsoft Limited Private Company")
            } elseif (jcTokensLoose($typed, $cand)) {
                $loose[] = $name;                    // typed only a part of the name
                continue;
            } else {
                continue;
            }
            if ($score > $best) {
                $best = $score;
                $canonical = $name;
            }
        }
        if ($canonical === null && count($loose) === 1) {
            $canonical = $loose[0];                  // only one company fits the short name
        }
        return $canonical;
    }

    function jcClaimCompany(mysqli $conn, int $userId, string $typedName): array
    {
        $result = ['status' => 'none', 'name' => $typedName, 'jobs' => 0];
        try {
            $canonical = jcResolveCompany($conn, $typedName);

            if ($canonical === null) {
                // brand-new company: show it in the Companies list too
                try {
                    $st = $conn->prepare('SELECT id FROM companies WHERE LOWER(TRIM(company_name)) = LOWER(TRIM(?)) LIMIT 1');
                    $st->bind_param('s', $typedName);
                    $st->execute();
                    if (!$st->get_result()->fetch_assoc()) {
                        $ins = $conn->prepare('INSERT INTO companies (company_name) VALUES (?)');
                        $ins->bind_param('s', $typedName);
                        $ins->execute();
                    }
                } catch (Throwable $e) { /* ignore */ }
                return $result;
            }

            // use the official company name; its jobs now show for this account
            $st = $conn->prepare('UPDATE users SET name = ? WHERE id = ?');
            $st->bind_param('si', $canonical, $userId);
            $st->execute();

            $st = $conn->prepare('SELECT COUNT(*) AS c FROM jobs WHERE company_name = ?');
            $st->bind_param('s', $canonical);
            $st->execute();
            $result['jobs'] = (int)($st->get_result()->fetch_assoc()['c'] ?? 0);

            try {
                $st = $conn->prepare('SELECT id FROM companies WHERE LOWER(TRIM(company_name)) = LOWER(TRIM(?)) LIMIT 1');
                $st->bind_param('s', $canonical);
                $st->execute();
                if (!$st->get_result()->fetch_assoc()) {
                    $ins = $conn->prepare('INSERT INTO companies (company_name) VALUES (?)');
                    $ins->bind_param('s', $canonical);
                    $ins->execute();
                }
            } catch (Throwable $e) { /* ignore */ }

            $result['status'] = 'linked';
            $result['name'] = $canonical;
        } catch (Throwable $e) {
            // never break signup / dashboard because of this helper
        }
        return $result;
    }
}
