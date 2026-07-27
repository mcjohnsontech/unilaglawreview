# Quality checks and deployment verification

## Automated repository checks

Run the complete local check from the repository root:

```bash
bash scripts/quality-check.sh
```

It requires PHP CLI, Node.js, and Python 3. The command:

- lints every tracked theme PHP file;
- parses each JavaScript file with Node.js;
- validates theme and ACF JSON;
- checks CSS braces, the canonical token block, and custom-property references;
- protects the relationship, PDF, accessibility, and bounded-query contracts.

GitHub Actions runs the same command with PHP 7.4, 8.1, and 8.2 on every pull
request and every branch push. PHP 7.4 is the theme's documented minimum; the
newer jobs protect compatibility with supported production runtimes. The
workflow has read-only repository permission and cancels superseded runs on the
same ref.

Earlier feature-branch commits had no visible workflow result because the
workflow only listened for pushes to `main`, pull requests, and manual runs.
Listening to every branch push now provides feedback before a pull request is
opened. Do not describe a commit as passing CI until GitHub has completed the
corresponding workflow run.

## EasyWP deployment

GitHub Actions validates source; it does not deploy to EasyWP. Publish the theme
through the existing EasyWP deployment process, then verify the public result.

The theme exposes its non-sensitive version as:

```html
<meta name="unilaglaw-release" content="1.9.0">
```

This separates a successful source push from a confirmed production release.
After deployment, run:

```bash
bash scripts/verify-deployment.sh https://unilaglawreview.com 1.9.0
```

The verifier requires HTTP 200 HTML responses from the homepage, Issues, About,
and Submissions pages, then confirms the expected release marker on the
homepage. It uses bounded timeouts and retries because shared WordPress hosting
can respond slowly.

The same check can be started manually from the **Theme quality** workflow:

1. Select **Run workflow**.
2. Enable **Verify the deployed public site after quality checks**.
3. Confirm the public URL and expected release.
4. Run the workflow only after EasyWP has received the reviewed commit.

## Runtime acceptance checks

Automation cannot safely infer real journal records or mutate production.
Complete these read-only/manual checks after deployment:

1. Open a Volume, an Issue, an Article, and an Author page.
2. Confirm Volume and Issue labels are not duplicated.
3. Confirm Article, Issue, and Volume archives paginate.
4. Test the mobile menu using touch, keyboard, Escape, and an outside click.
5. Test print and citation-copy actions on an Article.
6. Download one local Article PDF and one full-Issue PDF.
7. Download one R2-offloaded PDF and confirm its MIME type and filename.
8. Submit the Forminator form selected in Journal Settings, then remove the test record.
9. Confirm administrators see configuration warnings that visitors do not.
10. Open **Tools → Site Health → Status** and review both Journal tests.
11. Purge EasyWP/CDN caches and repeat the public release verification.

Do not place EasyWP, WordPress, R2, or SFTP credentials in this repository or in
workflow inputs.
