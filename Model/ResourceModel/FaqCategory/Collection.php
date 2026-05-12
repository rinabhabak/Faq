<?php
/**
 * Class Collection
 *
 * PHP version 7
 *
 * @category Sparsh
 * @package  Sparsh_Faq
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
namespace Sparsh\Faq\Model\ResourceModel\FaqCategory;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{    
    /**
     * _idFieldName
     *
     * @var string
     */
    protected $_idFieldName = 'faq_category_id';    
    /**
     * _eventPrefix
     *
     * @var string
     */
    protected $_eventPrefix = 'sparsh_faq_category_collection';    
    /**
     * _eventObject
     *
     * @var string
     */
    protected $_eventObject = 'faq_category_collection';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Sparsh\Faq\Model\FaqCategory::class,
            \Sparsh\Faq\Model\ResourceModel\FaqCategory::class
        );
    }
}
