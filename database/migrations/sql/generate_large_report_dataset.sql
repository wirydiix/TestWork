-- SQL для DBeaver/PostgreSQL.
-- Нагрузочный скрипт для генерации больших тестовых данных.
-- Запускать только на локальной/тестовой базе после Laravel migrations.
--
-- По умолчанию создается:
-- 1 000 производителей
-- 1 000 000 товаров
-- 30 000 000 цен
-- 100 000 записей журнала процессов
--
-- Скрипт не очищает таблицы автоматически. Если нужна чистая генерация,
-- сначала явно очистите тестовую БД вручную.

DO $$
DECLARE
    manufacturer_count integer := 1000;
    product_count integer := 1000000;
    category_count integer := 100;
    price_days_count integer := 30;
    report_process_count integer := 100000;
BEGIN
    RAISE NOTICE 'Проверяем схемы rpt и utils';
    CREATE SCHEMA IF NOT EXISTS rpt;
    CREATE SCHEMA IF NOT EXISTS utils;

    SET LOCAL search_path TO rpt, public;
    SET LOCAL synchronous_commit TO off;

    RAISE NOTICE 'Генерируем производителей: %', manufacturer_count;
    INSERT INTO rpt.manufacturer (manufacturer_name)
    SELECT 'Manufacturer ' || series.id
    FROM generate_series(1, manufacturer_count) AS series(id);

    RAISE NOTICE 'Генерируем товары: %', product_count;
    INSERT INTO rpt.product (product_name, category_id, manufacturer_id)
    SELECT
        'Product ' || series.id,
        ((series.id - 1) % category_count) + 1,
        ((series.id - 1) % manufacturer_count) + 1
    FROM generate_series(1, product_count) AS series(id);

    RAISE NOTICE 'Генерируем цены: %', product_count * price_days_count;
    INSERT INTO rpt.price (product_id, price, price_date)
    SELECT
        product.product_id,
        round((10 + random() * 99990)::numeric, 2),
        CURRENT_DATE - price_day.day_offset
    FROM rpt.product
    CROSS JOIN generate_series(0, price_days_count - 1) AS price_day(day_offset);

    RAISE NOTICE 'Генерируем журнал процессов: %', report_process_count;
    INSERT INTO rpt.report_process (
        rp_pid,
        rp_start_datetime,
        rp_exec_time,
        ps_id,
        rp_file_save_path
    )
    SELECT
        1000 + (series.id % 9000),
        now() - (series.id || ' seconds')::interval,
        round((random() * 300)::numeric, 3),
        ((series.id - 1) % 3) + 1,
        CASE
            WHEN ((series.id - 1) % 3) + 1 = 2
                THEN 'reports/load_test_report_' || series.id || '.csv'
            ELSE NULL
        END
    FROM generate_series(1, report_process_count) AS series(id);

    RAISE NOTICE 'Обновляем статистику планировщика PostgreSQL';
    ANALYZE rpt.manufacturer;
    ANALYZE rpt.product;
    ANALYZE rpt.price;
    ANALYZE rpt.report_process;

    RAISE NOTICE 'Генерация завершена';
END $$;

SELECT 'manufacturer' AS table_name, count(*) AS rows_count FROM rpt.manufacturer
UNION ALL
SELECT 'product' AS table_name, count(*) AS rows_count FROM rpt.product
UNION ALL
SELECT 'price' AS table_name, count(*) AS rows_count FROM rpt.price
UNION ALL
SELECT 'report_process' AS table_name, count(*) AS rows_count FROM rpt.report_process
ORDER BY table_name;
