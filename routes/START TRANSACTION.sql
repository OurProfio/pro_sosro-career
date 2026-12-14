START TRANSACTION;

SET @id = 'APL20261100004';

INSERT INTO
    THRM_APP_PERSONAL_DATA (
        APPLICANT_ID,
        FIRST_NAME,
        MIDDLE_NAME,
        LAST_NAME,
        GENDER,
        RELIGION_ID,
        BIRTH_PLACE,
        DATE_OF_BIRTH,
        MARITAL_STATUS,
        ADDRESS1,
        NRIC,
        PHONE,
        EMAIL,
        NATIONALITY_ID,
        COMPANY_ID,
        STATUSAPP,
        IS_INTERNAL,
        APPLIED_DATE,
        CREATEDDATE,
        CREATEDBY,
        UPDATEDDATE,
        UPDATEDBY
    )
VALUES (
        @id,
        'NAMA',
        'TENGAH',
        'BELAKANG',
        0,
        'Islam',
        'JAKARTA',
        '2000-01-01 00:00:00',
        0,
        'ALAMAT LENGKAP',
        '3170000000000000',
        '08123456789',
        'email@contoh.com',
        'ID',
        73,
        'A',
        'N',
        NOW(),
        NOW(),
        'SYSTEM',
        NOW(),
        'SYSTEM'
    );

INSERT INTO
    THRM_APP_FAMILY (
        APPLICANT_ID,
        APPFAMILY_NAME,
        APPFAMILY_RELATIONSHIP_ID,
        APPFAMILY_BIRTHPLACE,
        APPFAMILY_DOB,
        APPFAMILY_GENDER,
        APPFAMILY_OCCUPATION,
        APPFAMILY_PHONE,
        APPFAMILY_LASTEDUCATION,
        ALIVE_STATUS,
        APPFAMILY_DEPENDENTSTS
    )
VALUES (
        @id,
        'NAMA AYAH',
        1,
        'JAKARTA',
        '1970-01-01 00:00:00',
        'M',
        'WIRASWASTA',
        '08111111111',
        'SMA',
        1,
        0
    ),
    (
        @id,
        'NAMA IBU',
        2,
        'JAKARTA',
        '1972-01-01 00:00:00',
        'F',
        'IBU RUMAH TANGGA',
        '08122222222',
        'SMA',
        1,
        0
    );

INSERT INTO
    THRM_APP_EDUCATION (
        APPLICANT_ID,
        EDUTYPE_ID,
        EDU_NAME,
        MAJOR,
        START_YEAR,
        END_YEAR,
        GPA,
        GPASCALE,
        CITY,
        COUNTRY
    )
VALUES (
        @id,
        5,
        'NAMA UNIVERSITAS',
        'TEKNIK INFORMATIKA',
        2018,
        2022,
        3.50,
        '4',
        'JAKARTA',
        'ID'
    );

INSERT INTO
    THRM_APP_JOB_EXP (
        APPLICANT_ID,
        JOB_POSITION,
        COMPANY_NAME,
        COMPANY_ADDR,
        COMPANY_PHONE,
        START_MONTH,
        START_YEAR,
        END_MONTH,
        END_YEAR,
        LAST_SALARY,
        CURRENCY_ID,
        JOB_DESC,
        TERMINATION_REASON,
        SUPERIOR_NAME,
        SUPERIOR_POSITION
    )
VALUES (
        @id,
        'STAFF',
        'PT CONTOH',
        'JAKARTA',
        '021123456',
        1,
        2022,
        12,
        2024,
        6000000,
        'IDR',
        'DESKRIPSI PEKERJAAN',
        'HABIS KONTRAK',
        'NAMA ATASAN',
        'MANAGER'
    );

INSERT INTO
    THRM_APP_HISTORY (
        APPLICANT_ID,
        APPLIED_DATE,
        EXPECTED_SALARY,
        CURRENCY_ID,
        APPSTS,
        COMPANY_ID,
        CREATEDBY,
        CREATEDDATE,
        UPDATEDBY,
        UPDATEDDATE
    )
VALUES (
        @id,
        NOW(),
        7000000,
        'IDR',
        1,
        73,
        'SYSTEM',
        NOW(),
        'SYSTEM',
        NOW()
    );

COMMIT;
