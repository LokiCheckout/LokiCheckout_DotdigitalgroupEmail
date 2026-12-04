<?php // phpcs:ignoreFile
declare(strict_types=1);

namespace Magento\Quote\Model;

if (!class_exists(QuoteIdMaskFactory::class)) {
    /**
     * Stand-in for the generated factory, which does not exist when running unit tests without code generation
     */
    class QuoteIdMaskFactory
    {
        /**
         * @param array<string, mixed> $data
         */
        public function create(array $data = []): QuoteIdMask
        {
            throw new \LogicException('Stub factory needs to be mocked');
        }
    }
}
