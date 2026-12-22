<?php

require __DIR__ . '/../vendor/autoload.php';

$client = new Aws\S3\S3Client([
    'version' => 'latest',
    'region' => 'us-east-1',
    'endpoint' => 'http://minio:9000',
    'use_path_style_endpoint' => true,
    'credentials' => [
        'key' => getenv('MINIO_ROOT_USER'),
        'secret' => getenv('MINIO_ROOT_PASSWORD'),
    ],
]);

$bucket = 'dokumentasi';
if (!$client->doesBucketExistV2($bucket)) {
    $client->createBucket(['Bucket' => $bucket]);
}
$client->putBucketPolicy([
    'Bucket' => $bucket,
    'Policy' => json_encode([
        'Version' => '2012-10-17',
        'Statement' => [[
            'Effect' => 'Allow',
            'Principal' => ['AWS' => ['*']],
            'Action' => ['s3:GetObject'],
            'Resource' => ['arn:aws:s3:::' . $bucket . '/*'],
        ]],
    ], JSON_THROW_ON_ERROR),
]);
echo "Bucket dokumentasi siap.\n";
