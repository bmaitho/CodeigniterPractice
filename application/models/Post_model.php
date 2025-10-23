<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model
{
    private $table = 'posts';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Return all posts, joined with category name, newest first.
     * Used by /posts/list to feed DataTables.
     */
    public function all()
    {
        $this->db->select('
            posts.id,
            posts.title,
            posts.category_id,
            posts.body,
            posts.image_path,
            posts.status,
            posts.created_at,
            categories.name AS category_name
        ');
        $this->db->from($this->table);
        $this->db->join('categories', 'categories.id = posts.category_id', 'left');
        $this->db->order_by('posts.id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Create a post.
     * $data keys: title, category_id, body, image_path (nullable), status
     */
    public function create(array $data)
    {
        $ok = $this->db->insert($this->table, $data);
        return $ok ? $this->db->insert_id() : false;
    }

    /**
     * Find single post by id (raw post row, no join).
     */
    public function find($id)
    {
        return $this->db->get_where($this->table, ['id' => (int)$id])->row_array();
    }

    /**
     * Update post fields.
     */
    public function update($id, array $data)
    {
        return $this->db->where('id', (int)$id)->update($this->table, $data);
    }

    /**
     * Delete post by id.
     */
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => (int)$id]);
    }
}
