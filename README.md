
# to enable event for notification handling

# login as root user of mySQL server and run
SET GLOBAL event_scheduler="ON";

# query using dynamodb index (GSI - Global Secondary Index)
aws dynamodb query  --table-name salon-promo --index-name countryCode-index --key-condition-expression "countryCode = :countryCode" --expression-attribute-values  '{":countryCode":{"S":"SG"
}}' --profile smak-dev


# tailing PHP error logs

Open terminal (Git bash terminal)
below command will show last (latest logs)
`$ tail -f /c/xampp/apache/logs/error.log`

# Query Caching for database

Let's start with
query caching. Query caching is available by default on MariaDB; to verify if the
installation has a query cache we will use the `have_query_cache` global variable

go to php myadmin
`show variables like 'have_query_cache'`

Now that we have a query cache, let's verify if it is active. To do this, we will use the
query_cache_type global variable, shown as follows:

use maiderpdb;
SET GLOBAL query_cache_type='ON';
show variables like 'query_cache_type';

show variables like 'query_cache_size';

## to see how many hits etc..

SHOW STATUS LIKE 'Qcache%'

Note: One thing to verify is the Qcache_not_cached variable that is high for
our database. This is due to the use of prepared statements. The prepared statements
are not cached by MariaDB.

Another important variable to keep an eye on is the
Qcache_lowmem_prunes variable that will give us an idea of the number of queries
that were deleted due to low memory

From these stats, we understand that for as long as we use the prepared statements,
our queries will not be cached on the database server. So, we should use a
combination of prepared statements and raw SQL statements, depending on our use
cases.

# OpCache

Advanced caching techniques
In the last two sections, we discussed database caching and memory caching to store
data for faster retrieval. In this section, we will go over caches such as OpCache and
Varnish. PHP is an interpreter language and the code has to be executed every single
time. The process of execution happens in two steps, where the code is converted
into operational byte code and is then executed. PHP 5.5 arrives with OpCache that
caches the precompiled bytecode present in the memory and executes it. Though
OpCache arrives by default with PHP 5.5, it is not enabled by default. To enable
OpCache, we have to modify our php.ini file, as shown in the following code from

/etc/php5/apache2/php.ini:

opcache.enable=1
opcache.memory_consumption=64
opcache.use_cwd=1

In this snippet, we enable OpCache and allocate 64 MB of memory for storing
the bytecode. We also enable the use_cwd setting to append the current working
directory to the script key. This will avoid any collisions between our cache keys.
Once the changes are made, the web server has to be restarted for the changes to
be applied. To verify the performance gains, we can use a profiler such as xhprof
to understand how OpCache helps us by caching the bytecode

# to create PAGE break in PDF (html2PDF)

<div style="page-break-after: always;"></div>


# xdebug settings in php.ini
paste as follows


[XDebug]
zend_extension = "c:\xampp\php\ext\php_xdebug.dll"
;zend_extension = "c:\xampp\php\ext\php_xdebug-2.9.7-7.4-vc15-x86_64.dll"
xdebug.remote_autostart = 1
xdebug.profiler_append = 0
xdebug.profiler_enable = 0
xdebug.profiler_enable_trigger = 0
xdebug.profiler_output_dir = "c:\xampp\tmp"
;xdebug.profiler_output_name = "cachegrind.out.%t-%s"
xdebug.remote_enable = 1
xdebug.remote_handler = "dbgp"
xdebug.remote_host = "127.0.0.1"
xdebug.remote_log = "c:\xampp\tmp\xdebug.txt"
xdebug.remote_port = 9000
xdebug.trace_output_dir = "c:\xampp\tmp"
;36000 = 10h
xdebug.remote_cookie_expire_time = 36000


# enabling support for PDF generation
## GD library is required
### in centos

`yum install gd gd-devel php-gd`

restat apache
### restart php-fpm
sudo systemctl restart php-fpm

# install php code sniffer

phpcs = to find conding standard errors
phpcbf = to fix coding standard errors


What’s the benefit of using PHP CodeSniffer?

PHP CodeSniffer shows you coding standard errors and phpcbf help fix you basic coding standard problems. By using PHP CodeSniffer, you don’t have to worry that much for the coding standard. When someone new comes to join the team, it’s much easier for him/her and for the rest of the team as well.

got to project root 

`composer require --dev squizlabs/php_codesniffer` (this will install both phpcs and phpcbf)

How to run

To find coding standard errors from  index.php  file

`./vendor/bin/phpcs index.php`

If you wish to check your code against the PSR-12 coding standard, use the --standard command line argument:

`$ phpcs --standard=PSR12 /path/to/code-directory`

to fix coding standard errors

`./vendor/bin/phpcbf index.php`



create phpcs.xml in root of file (it has some folders we exlude)

Now, when you run phpcs on your project directory it will check with PSR2 coding standard and will show the errors to fix some of those errors, you just run phpcbf and it will help you fix. The rest which can’t fix from phpcbf need to be fixed by you or your teammate. Like that, everyone is happy to code on the PSR2 coding standard project.

create a pre-commit file and copy to git-hooks

`cp git-hooks/pre-commit .git/hooks/pre-commit`
`chmod +x .git/hooks/pre-commit`

