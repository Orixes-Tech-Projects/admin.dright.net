-- Book Demo public form + admin submissions (GITEX / secure link)
-- Run against the admin MySQL database (DB_NAME).

CREATE TABLE IF NOT EXISTS `book_demo_link` (
  `UID` int NOT NULL AUTO_INCREMENT,
  `SystemDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `SystemUpdatedDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `Title` varchar(255) NOT NULL DEFAULT 'GITEX Global 2026',
  `Token` varchar(64) NOT NULL,
  `Status` varchar(20) NOT NULL DEFAULT 'active',
  `Archive` smallint NOT NULL DEFAULT 0,
  PRIMARY KEY (`UID`),
  UNIQUE KEY `uk_book_demo_token` (`Token`),
  KEY `idx_book_demo_link_status` (`Status`),
  KEY `idx_book_demo_link_archive` (`Archive`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `book_demo_requests` (
  `UID` int NOT NULL AUTO_INCREMENT,
  `SystemDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `FullName` varchar(200) NOT NULL,
  `Phone` varchar(50) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Website` varchar(255) DEFAULT NULL,
  `Country` varchar(100) NOT NULL,
  `DemoProducts` text NOT NULL,
  `Reason` varchar(255) NOT NULL,
  `EventName` varchar(100) NOT NULL DEFAULT 'GITEX Global 2026',
  `LinkToken` varchar(64) DEFAULT NULL,
  `IpAddress` varchar(45) DEFAULT NULL,
  `UserAgent` varchar(500) DEFAULT NULL,
  `Archive` smallint NOT NULL DEFAULT 0,
  PRIMARY KEY (`UID`),
  KEY `idx_book_demo_req_date` (`SystemDate`),
  KEY `idx_book_demo_req_email` (`Email`),
  KEY `idx_book_demo_req_archive` (`Archive`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `book_demo_link` (`Title`, `Token`, `Status`, `Archive`)
SELECT 'GITEX Global 2026', 'gd26a7f3c9e1b84d2f6a0c5e8b1937d4e6f2a1c0b9', 'active', 0
WHERE NOT EXISTS (
  SELECT 1 FROM `book_demo_link` WHERE `Archive` = 0 AND `Status` = 'active'
);

INSERT INTO `admin_access` (`Module`, `AccessKey`, `Description`)
SELECT 'Extended', 'book_demo_list', 'Book Demo Requests List'
WHERE NOT EXISTS (
  SELECT 1 FROM `admin_access` WHERE `AccessKey` = 'book_demo_list'
);

INSERT INTO `admin_access` (`Module`, `AccessKey`, `Description`)
SELECT 'Extended', 'book_demo_view', 'Book Demo Request Detail'
WHERE NOT EXISTS (
  SELECT 1 FROM `admin_access` WHERE `AccessKey` = 'book_demo_view'
);

INSERT INTO `admin_access` (`Module`, `AccessKey`, `Description`)
SELECT 'Extended', 'book_demo_link', 'Book Demo Secure Link / QR'
WHERE NOT EXISTS (
  SELECT 1 FROM `admin_access` WHERE `AccessKey` = 'book_demo_link'
);

INSERT INTO `admin_access` (`Module`, `AccessKey`, `Description`)
SELECT 'Extended', 'book_demo_delete', 'Book Demo Request Delete'
WHERE NOT EXISTS (
  SELECT 1 FROM `admin_access` WHERE `AccessKey` = 'book_demo_delete'
);

-- Grant new keys to users who already have Extended profile/support access
INSERT INTO `system_users_access` (`UserID`, `AccessID`)
SELECT DISTINCT sua.UserID, aa.UID
FROM `system_users_access` sua
INNER JOIN `admin_access` existing
  ON existing.UID = sua.AccessID
 AND existing.AccessKey IN ('extended_profiles_list', 'extended_clinta_support_list')
CROSS JOIN `admin_access` aa
WHERE aa.AccessKey IN ('book_demo_list', 'book_demo_view', 'book_demo_link', 'book_demo_delete')
  AND NOT EXISTS (
    SELECT 1 FROM `system_users_access` x
    WHERE x.UserID = sua.UserID AND x.AccessID = aa.UID
  );
