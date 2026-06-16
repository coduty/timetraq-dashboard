# Graph Report - .  (2026-06-16)

## Corpus Check
- 217 files · ~103,485 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 876 nodes · 1017 edges · 200 communities (160 shown, 40 thin omitted)
- Extraction: 95% EXTRACTED · 5% INFERRED · 0% AMBIGUOUS · INFERRED: 47 edges (avg confidence: 0.81)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- [[_COMMUNITY_Controller Framework Base|Controller Framework Base]]
- [[_COMMUNITY_PHPMailer Core|PHPMailer Core]]
- [[_COMMUNITY_SMTP Transport|SMTP Transport]]
- [[_COMMUNITY_Module Loader MX|Module Loader MX]]
- [[_COMMUNITY_Client Model|Client Model]]
- [[_COMMUNITY_Account Model|Account Model]]
- [[_COMMUNITY_Client Controller|Client Controller]]
- [[_COMMUNITY_Curl HTTP Library|Curl HTTP Library]]
- [[_COMMUNITY_Account Controller|Account Controller]]
- [[_COMMUNITY_Homepage Model|Homepage Model]]
- [[_COMMUNITY_Auth Controller|Auth Controller]]
- [[_COMMUNITY_User Model|User Model]]
- [[_COMMUNITY_Location Config Controller|Location Config Controller]]
- [[_COMMUNITY_User Controller|User Controller]]
- [[_COMMUNITY_Announcement Model|Announcement Model]]
- [[_COMMUNITY_Client SGR Model|Client SGR Model]]
- [[_COMMUNITY_Location Config Model|Location Config Model]]
- [[_COMMUNITY_Payroll Config Model|Payroll Config Model]]
- [[_COMMUNITY_Controller Detail Actions|Controller Detail Actions]]
- [[_COMMUNITY_PHPMailer Composer Config|PHPMailer Composer Config]]
- [[_COMMUNITY_Homepage Controller|Homepage Controller]]
- [[_COMMUNITY_POP3 Protocol|POP3 Protocol]]
- [[_COMMUNITY_MX Router|MX Router]]
- [[_COMMUNITY_Announcement Controller|Announcement Controller]]
- [[_COMMUNITY_User Lifecycle Actions|User Lifecycle Actions]]
- [[_COMMUNITY_HTML Filtering|HTML Filtering]]
- [[_COMMUNITY_User Group Model|User Group Model]]
- [[_COMMUNITY_ICS Calendar Generator|ICS Calendar Generator]]
- [[_COMMUNITY_NTLM Authentication|NTLM Authentication]]
- [[_COMMUNITY_User Profile Model|User Profile Model]]
- [[_COMMUNITY_MX Module System|MX Module System]]
- [[_COMMUNITY_CI Framework Bootstrap|CI Framework Bootstrap]]
- [[_COMMUNITY_User Group Privilege|User Group Privilege]]
- [[_COMMUNITY_PHPMailer OAuth Google|PHPMailer OAuth Google]]
- [[_COMMUNITY_PHPMailer Extras Package|PHPMailer Extras Package]]
- [[_COMMUNITY_Menu Model|Menu Model]]
- [[_COMMUNITY_App Composer Config|App Composer Config]]
- [[_COMMUNITY_Auth Model|Auth Model]]
- [[_COMMUNITY_MX Config|MX Config]]
- [[_COMMUNITY_MX Language|MX Language]]
- [[_COMMUNITY_PHPMailer Exception|PHPMailer Exception]]
- [[_COMMUNITY_PHPMailer OAuth Base|PHPMailer OAuth Base]]
- [[_COMMUNITY_MyPHPMailer Wrapper|MyPHPMailer Wrapper]]
- [[_COMMUNITY_Redis Library|Redis Library]]
- [[_COMMUNITY_CI MX Bootstrap|CI MX Bootstrap]]
- [[_COMMUNITY_PHPMailer Autoload|PHPMailer Autoload]]
- [[_COMMUNITY_Cluster 51|Cluster 51]]
- [[_COMMUNITY_Config 403forbidden|Config: 403forbidden]]

## God Nodes (most connected - your core abstractions)
1. `PHPMailer` - 105 edges
2. `SMTP` - 38 edges
3. `User` - 35 edges
4. `Account` - 28 edges
5. `Client` - 27 edges
6. `M_client` - 27 edges
7. `M_account` - 26 edges
8. `httpSend()` - 24 edges
9. `Curl` - 24 edges
10. `MX_Loader` - 24 edges

## Surprising Connections (you probably didn't know these)
- `MY_Router` --inherits--> `MX_Router`  [EXTRACTED]
  application/core/MY_Router.php → application/third_party/MX/Router.php
- `PHPMailerOAuth` --inherits--> `PHPMailer`  [EXTRACTED]
  application/libraries/PHPMailer/class.phpmaileroauth.php → application/libraries/PHPMailer/class.phpmailer.php
- `Account` --inherits--> `MX_Controller`  [EXTRACTED]
  application/modules/account/controllers/Account.php → application/third_party/MX/Controller.php
- `Announcement` --inherits--> `MX_Controller`  [EXTRACTED]
  application/modules/announcement/controllers/Announcement.php → application/third_party/MX/Controller.php
- `Auth` --inherits--> `MX_Controller`  [EXTRACTED]
  application/modules/auth/controllers/Auth.php → application/third_party/MX/Controller.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **PHPMailer extras: optional additional classes** — phpmailer_extras_easypeasyics, phpmailer_extras_htmlfilter, phpmailer_extras_ntlm_sasl_client [EXTRACTED 1.00]

## Communities (200 total, 40 thin omitted)

### Community 0 - "Controller Framework Base"
Cohesion: 0.05
Nodes (6): Client_sgr, Login, Payroll_config, User_group, User_profile, MX_Controller

### Community 3 - "Module Loader MX"
Cohesion: 0.12
Nodes (3): CI_Loader, MY_Loader, MX_Loader

### Community 21 - "PHPMailer Composer Config"
Cohesion: 0.13
Nodes (14): authors, autoload, classmap, description, license, name, require, require-dev (+6 more)

### Community 24 - "MX Router"
Cohesion: 0.29
Nodes (3): CI_Router, MY_Router, MX_Router

### Community 28 - "HTML Filtering"
Cohesion: 0.22
Nodes (3): HTMLFilter(), tln_sanitize(), tln_tagprint()

### Community 36 - "CI Framework Bootstrap"
Cohesion: 0.29
Nodes (3): CI_Controller, Welcome, CI

### Community 39 - "PHPMailer Extras Package"
Cohesion: 0.29
Nodes (7): EasyPeasyICS - ICS/vCal generator for calendar events, HTMLawed - comprehensive HTML filtering library, htmlfilter - HTML filtering against XSS attacks, HTMLPurifier - comprehensive HTML filtering library, NTLM SASL client - NTLM authentication for MS Windows mail servers, PHPMailer - PHP email sending library, SMTP transport used by PHPMailer for NTLM auth

### Community 41 - "App Composer Config"
Cohesion: 0.40
Nodes (4): config, platform-check, require, vlucas/phpdotenv

## Knowledge Gaps
- **18 isolated node(s):** `vlucas/phpdotenv`, `platform-check`, `name`, `type`, `description` (+13 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **40 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `MX_Controller` connect `Controller Framework Base` to `Client Controller`, `Account Controller`, `Auth Controller`, `Location Config Controller`, `User Controller`, `Homepage Controller`, `Announcement Controller`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._
- **Why does `PHPMailer` connect `PHPMailer Core` to `PHPMailer Addressing`, `PHPMailer Exception`, `PHPMailer Internal Helpers`, `PHPMailer OAuth Base`, `PHPMailer Body Encoding`, `PHPMailer Address Header`, `PHPMailer Attachments`?**
  _High betweenness centrality (0.025) - this node is a cross-community bridge._
- **Why does `User` connect `User Controller` to `User Lifecycle Actions`, `Controller Framework Base`, `Controller Detail Actions`?**
  _High betweenness centrality (0.013) - this node is a cross-community bridge._
- **What connects `vlucas/phpdotenv`, `platform-check`, `name` to the rest of the system?**
  _19 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Controller Framework Base` be split into smaller, more focused modules?**
  _Cohesion score 0.052564102564102565 - nodes in this community are weakly interconnected._
- **Should `PHPMailer Core` be split into smaller, more focused modules?**
  _Cohesion score 0.06025641025641026 - nodes in this community are weakly interconnected._
- **Should `SMTP Transport` be split into smaller, more focused modules?**
  _Cohesion score 0.1039136302294197 - nodes in this community are weakly interconnected._