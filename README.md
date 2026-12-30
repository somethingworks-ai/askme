# askme.
No stupid questions. No invented answers.

Free WordPress chatbot by [goatstudio](https://goatstudio.com). WordPress + MySQL + OpenAI; no embeddings or vector database.

## The story behind askme.

Read the full article on **Something Works**.

- **English** · [I Built an AI Chatbot with Just WordPress and MySQL. Where’s the Vector Database?](https://somethingworks.ai/en/wordpress-ai-chatbot-without-vector-database/)
- **繁體中文** · [我做了一個 AI 聊天機器人，只用了 WordPress 和 MySQL。向量資料庫呢？](https://somethingworks.ai/zh-hant/wordpress-ai-chatbot-without-vector-database-zh/)

## Install on staging
1. Upload the ZIP in Plugins > Add New > Upload Plugin and activate.
2. Open askme. > Settings. Set an OpenAI API key and compatible Chat Completions model (default gpt-6-luna). Alternatively define ASKME_OPENAI_KEY in wp-config.php. Keys entered in admin are stored in WordPress options, not encrypted.
3. Optionally configure reCAPTCHA v3 site and secret keys for this domain. Both are required to enable verification. Set rate limit, retention, position and accent.
4. Test in Playground before enabling the public widget. Enable and save, then clear site cache.
5. Edit posts to add catalogue summaries and supplementary public knowledge. The catalogue is derived live from published non-password-protected posts, tags and summaries (fallback: excerpt of content).
6. Review unanswered questions and save approved public answers. Clear the approved answer to revoke it.

## Retrieval
Smart mode sends catalogue and recent session history to OpenAI for article selection, then sends selected articles and up to 100 approved answers to OpenAI for grounded answering. Full mode skips selection. Exact evidence quotes are checked against retrieved documents; this does not guarantee factual entailment. No attachments, diagrams, pages or external URLs are ingested. All processed questions, including rejected and API failures, are logged; invalid/rate-limited requests are not logged. Playground requests are logged too. Logs include token usage and timing, not calculated prices. Approved answers are retained beyond the log retention period. Deactivation preserves data; no automatic uninstall deletion.

## Security and privacy
Public endpoint uses per-IP transient rate limiting (best effort, not atomic) and optional reCAPTCHA. Set OpenAI project spending limits and use host/WAF rate limits before public deployment. Reader questions and selected public content are sent to OpenAI; disclose this in your privacy policy. Do not enter confidential information in supplementary knowledge. Session IDs are random bearer identifiers held in sessionStorage. No goatstudio telemetry. Review and test on staging; this is an initial tutorial implementation, not a security-audited product. WordPress cron handles retention and requires traffic or a real cron trigger.

## Smoke tests
- Activate; verify admin pages and table creation.
- Add published post and summary; ask a documented question, check citation and log.
- Ask undocumented design decision; verify unanswered queue.
- Approve answer and ask again; verify approved knowledge is used.
- Ask unrelated spam; verify rejected log.
- Test Chinese and English, both retrieval modes, mobile widget and both positions.
- Verify invalid key, CAPTCHA and rate limit failures; verify draft/private/password-protected posts are excluded.

License: GPL-2.0-or-later. OpenAI API usage is paid separately.

## 1.0.3 — Automatic catalogue summaries

Under askme. → Catalogue, click Bulk Generate once to fill existing missing or outdated summaries. Keep the tab open. Generate Now runs one eligible post. Refresh any open editor after generation. Supplementary knowledge remains manual.

Automatic generation defaults to on. Saving an eligible published post queues a WP-Cron job. It runs on a subsequent cron tick and may be delayed on quiet sites. Change this preference in Catalogue. Generation sends the published article title and stripped body to the configured OpenAI model and incurs API charges even with the public widget disabled. Long articles exceeding the model context can fail. Check Catalogue for errors and retry there.

Manual summaries are protected. Clear the summary and save to resume generation. Failed generation retains the previous summary or the opening text fallback. Drafts and password-protected posts are excluded.

## 1.0.4 — Long articles

The answer step uses excerpts when the encoded input exceeds 96,000 bytes. Article openings and matching passages share the available space. Some details may be omitted. Playground diagnostics show the original and sent byte counts and the actual evidence supplied. This local budget is independent of model token limits. Selection and catalogue generation are unchanged.

## 1.0.5 — askme. by goatstudio

To upgrade from grillme. 1.0.4 on the same site, deactivate the old plugin first, then install and activate askme. Clear page and CDN caches. Check the Settings, Catalogue, Conversations and Playground tabs before enabling public access. The existing enabled setting carries over. Disable the old widget before upgrading if you want a private test.

Existing installations keep the same gm_options, gm_auto_summary and _gm_ metadata, and reuse the grillme_log table when gm_schema is 1. Fresh installations use askme_log. ASKME_OPENAI_KEY takes precedence over GRILLME_OPENAI_KEY and the saved key. Custom greetings are preserved. The old default becomes “Go ahead. Ask me.” Existing saved model IDs remain unchanged.

The REST endpoint is now /wp-json/askme/v1/ask and the reCAPTCHA action is askme. Update custom integrations. For interrupted summary jobs use Catalogue → Bulk Generate. Run only one plugin at a time.
