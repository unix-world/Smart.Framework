
-- START :: SQLite: Web/AuthUsers :: r.20260129 # smart.framework.v.8.7 ###

--

BEGIN;

-- Register in MetaData

INSERT INTO `_smartframework_metadata` (`id`, `description`) VALUES ('version@auth-users', 'v.2026.01.29');

-- Table Structure: Auth-Users #

CREATE TABLE 'auth_users' ( 														-- Web - Auth Users v.2026.01.29
	`id` CHARACTER VARYING(21) PRIMARY KEY NOT NULL, 								-- Unique ID :: STRING(21) ; as UUID.seq-UUID.num ; ex: XYZABC028W-0243756788
	`registered` CHARACTER VARYING(23) NOT NULL, 									-- Account Registration Date and Time: YYYY-MM-DD HH:II:SS
	`status` SMALLINT DEFAULT 0 NOT NULL, 											-- Account Status :: SMALLINT(0..255) as UINT8 ; 0 = Not Verified ; 1 = Verified ; 2..255 custom ...
	`cluster` CHARACTER VARYING(63) DEFAULT '' NOT NULL, 							-- User assigned sub-domain cluster :: STRING(63) ; srv1.dom.ext
	`email` CHARACTER VARYING(72) NOT NULL, 										-- User Email, used as Auth UserName :: STRING(72) ; abc123@dom.ext
	`password` CHARACTER VARYING(128) DEFAULT '' NOT NULL, 							-- User Password Hash :: STRING(60..128) ; BCrypt or similar algo ...
	`passalgo` SMALLINT DEFAULT 0 NOT NULL, 										-- Pass Hash Algo :: SMALLINT(0..255) as UINT8 ; 0 = None (empty, federated identity) 1 = Plain (unused, unsecure) ; 2..255 others ; ex: 77 = SfPass ; 78 = SfAPass ; 123 = BCrypt
	`passresetotc` CHARACTER VARYING(128) DEFAULT '' NOT NULL, 						-- Account Password Reset One Time Code
	`passresetcnt` BIGINT DEFAULT 0 NOT NULL, 										-- Account Password Reset Counter
	`passresetldt` CHARACTER VARYING(23) DEFAULT '1970-01-01 00:00:00' NOT NULL, 	-- Account Password Reset Last Date and Time: YYYY-MM-DD HH:II:SS
	`fa2` TEXT DEFAULT '' NOT NULL, 												-- 2FA Secret :: STRING(255) ; Base32 ; Encrypted
	`allowfed` CHARACTER VARYING(255) DEFAULT '' NOT NULL, 							-- Federated Login Allow :: STRING(255) ; `` = disallow all ; `*` = allow all ; `<google>` = allow just google ; `<google>,<github>` = allow just google or github
	`seckey` TEXT DEFAULT '' NOT NULL, 												-- Security Key :: TEXT ; Encrypted
	`signkeys` TEXT DEFAULT '' NOT NULL, 											-- User Public and Private Sign Keys :: TEXT ; Encrypted
	`priv` TEXT DEFAULT '' NOT NULL, 												-- Account Privileges List :: TEXT ; <priv1>,<priv2>
	`restr` TEXT DEFAULT '' NOT NULL, 												-- Account Restrictions List :: TEXT ; <restr1>,<restr2>
	`iprestr` TEXT DEFAULT '' NOT NULL, 											-- IP Restrictions List :: TEXT ; <ip1>,<ip2>
	`settings` TEXT DEFAULT '{}' NOT NULL, 											-- User Account various Settings :: JSON{} + Index # max 7 levels ; Relations, Accounts, etc...
	`quota` BIGINT DEFAULT 0 NOT NULL, 												-- Account Quota :: BIGINT(-1..INT64.MAX) ; -1 = Unlimited ; 0 = No Quota ; 1..n Quota in MB
	`name` CHARACTER VARYING(129) DEFAULT '' NOT NULL, 								-- Name :: STRING(129) ; Ex: John Doe
	`data` TEXT DEFAULT '{}' NOT NULL, 												-- User Data :: JSON{} + Indexed # max 2 levels only ; ex: country, city, ...
	`jwtserial` CHARACTER VARYING(21) DEFAULT '' NOT NULL, 							-- Auth JWT Serial ; STRING(21) ; as UUID.seq-UUID.str ; ex: 0W2H377UFZ-K8E9TWL007
	`jwtsignature` CHARACTER VARYING(255) DEFAULT '' NOT NULL, 						-- Auth JWT Signature ; STRING(255) ; B64u
	`lastseen` CHARACTER VARYING(23) DEFAULT '1970-01-01 00:00:00' NOT NULL, 		-- Account Last SignIn Date and Time: YYYY-MM-DD HH:II:SS
	`ipaddr` CHARACTER VARYING(39) NOT NULL, 										-- Account Last SignIn IP Address :: IPv4 / IPv6
	`authlog` TEXT DEFAULT '' NOT NULL 												-- Last Auth Data Log :: TEXT
);

CREATE UNIQUE INDEX 'auth_users__id__unq__pkey' ON `auth_users` (`id` ASC);
CREATE UNIQUE INDEX 'auth_users__email__unq'    ON `auth_users` (`email` ASC);
CREATE        INDEX 'auth_users__registered'    ON `auth_users` (`registered` DESC);
CREATE        INDEX 'auth_users__status'        ON `auth_users` (`status` ASC);
CREATE        INDEX 'auth_users__cluster'       ON `auth_users` (`cluster`);
CREATE        INDEX 'auth_users__passresetcnt'  ON `auth_users` (`passresetcnt`);
CREATE        INDEX 'auth_users__passresetldt'  ON `auth_users` (`passresetldt`);
CREATE        INDEX 'auth_users__quota'         ON `auth_users` (`quota`);
CREATE        INDEX 'auth_users__name'          ON `auth_users` (`name`);
CREATE        INDEX 'auth_users__lastseen'      ON `auth_users` (`lastseen`);
CREATE        INDEX 'auth_users__ipaddr'        ON `auth_users` (`ipaddr`);

--

COMMIT;

--
-- END #
--
