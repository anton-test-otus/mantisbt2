<?php
# MantisBT - A PHP based bugtracking system

# MantisBT is free software: you can redistribute it and/or modify
# it under the terms of the GNU General Public License as published by
# the Free Software Foundation, either version 2 of the License, or
# (at your option) any later version.
#
# MantisBT is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with MantisBT.  If not, see <http://www.gnu.org/licenses/>.

require_api( 'project_api.php' );

$t_soap_dir = dirname( __DIR__, 2 ) . '/api/soap/';
require_once( $t_soap_dir . 'mc_api.php' );

use Mantis\Exceptions\ClientException;

/**
 * A command that updates a project's view state only.
 */
class ProjectViewStateUpdateCommand extends Command {
	/**
	 * Project Id
	 * @var int
	 */
	private $id;

	/**
	 * Project View State
	 * @var int
	 */
	private $view_state;

	/**
	 * Constructor
	 *
	 * $p_data['query'] is expected to contain:
	 * - id (int)
	 *
	 * $p_data['payload'] is expected to contain:
	 * - view_state (array with id or name)
	 *
	 * @param array $p_data The command data.
	 */
	function __construct( array $p_data ) {
		parent::__construct( $p_data );
	}

	/**
	 * Validate the inputs and access level.
	 *
	 * @return void
	 * @throws ClientException
	 */
	protected function validate() {
		$this->id = (int)$this->query( 'id' );
		if( $this->id == ALL_PROJECTS || $this->id < 1 ) {
			throw new ClientException(
				'Project id is invalid',
				ERROR_INVALID_FIELD_VALUE,
				array( 'id' ) );
		}

		if( !project_exists( $this->id ) ) {
			throw new ClientException(
				'Project not found',
				ERROR_PROJECT_NOT_FOUND,
				array( $this->id ) );
		}

		global $g_project_override;
		$g_project_override = $this->id;

		$t_user_id = auth_get_current_user_id();
		if( !access_has_project_level( config_get( 'manage_project_threshold', null, $t_user_id, $this->id ) ) ) {
			throw new ClientException(
				'Access denied to update project',
				ERROR_ACCESS_DENIED );
		}

		if( !isset( $this->data['payload']['view_state'] ) ) {
			throw new ClientException(
				'Project view_state is required',
				ERROR_EMPTY_FIELD,
				array( 'view_state' ) );
		}

		$this->view_state = mci_get_project_view_state_id( $this->data['payload']['view_state'] );
	}

	/**
	 * Process the command.
	 *
	 * @return array
	 */
	protected function process() {
		project_update(
			$this->id,
			project_get_field( $this->id, 'name' ),
			project_get_field( $this->id, 'description' ),
			project_get_field( $this->id, 'status' ),
			$this->view_state,
			project_get_field( $this->id, 'file_path' ),
			project_get_field( $this->id, 'enabled' ),
			project_get_field( $this->id, 'inherit_global' )
		);

		project_clear_cache( $this->id );

		event_signal( 'EVENT_MANAGE_PROJECT_UPDATE', array( $this->id ) );

		$t_result = array();
		if( $this->option( 'return_project', false ) ) {
			$t_user_id = auth_get_current_user_id();
			$t_lang = mci_get_user_lang( $t_user_id );
			$t_result['project'] = mci_project_get( $this->id, $t_lang, /* detail */ true );
		} else {
			$t_result['id'] = $this->id;
		}

		return $t_result;
	}
}
