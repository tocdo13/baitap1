<?php 
class DeleteInTime extends Module
{
	function DeleteInTime($row)
	{
		Module::Module($row);
		if(User::can_admin(false,ANY_CATEGORY))
        {
            if(Url::get('cmd')=='delete')
            {
                require_once 'forms/delete.php';
                $this->add_form(new DeleteInTimeForm());
            }
            else
            {
                require_once 'forms/option.php';
                $this->add_form(new DeleteInTimeOption());
            }
		}
        else
        {
			URL::access_denied();
		}
	}
}
?>