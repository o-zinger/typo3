#
# Table structure for table 'tx_remotejobs_domain_model_job'
#
CREATE TABLE tx_remotejobs_domain_model_job (
        uid int(11) unsigned NOT NULL auto_increment,
        pid int(11) DEFAULT '0' NOT NULL,

        title varchar(255) DEFAULT '' NOT NULL,
        contact varchar(255) DEFAULT '' NOT NULL,
        contact_phone varchar(255) DEFAULT '' NOT NULL,
        meta_description varchar(255) DEFAULT '' NOT NULL,
        meta_keywords varchar(255) DEFAULT '' NOT NULL,
        description text,
        publication_link varchar(255) DEFAULT '' NOT NULL,
        application_deadline int(11) unsigned DEFAULT '0' NOT NULL,
        import_source varchar(1024) DEFAULT '' NOT NULL,
        tstamp int(11) unsigned DEFAULT '0' NOT NULL,
        crdate int(11) unsigned DEFAULT '0' NOT NULL,
        cruser_id int(11) unsigned DEFAULT '0' NOT NULL,
        deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
        hidden tinyint(4) unsigned DEFAULT '0' NOT NULL,
        starttime int(11) unsigned DEFAULT '0' NOT NULL,
        endtime int(11) unsigned DEFAULT '0' NOT NULL,

        sys_language_uid int(11) DEFAULT '0' NOT NULL,
        l10n_parent int(11) DEFAULT '0' NOT NULL,
        l10n_diffsource mediumblob,
        l10n_state text,

        PRIMARY KEY (uid),
        KEY parent (pid),
        KEY deleted (deleted),
        KEY hidden (hidden)
);
